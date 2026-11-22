<?php

namespace App\Services;

use App\Models\BarangKeluar;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Mail\StockNotificationMail;
use Illuminate\Support\Facades\Mail;

class AdaptiveThresholdService
{

    /**
     * Jumlah rekap harian terakhir yang dipakai untuk menghitung
     * D̄ (rata-rata per hari) dan D maks (pemakaian harian terbesar).
     *
     * Delimitasi desain: N = 10, berdasarkan pola data riil coffee shop
     * (81% barang memiliki minimal 10 rekap harian barang keluar).
     */
    private const N_REKAP_HARIAN = 10;

    /**
     * Menghitung statistik pemakaian satu barang dari N rekap harian terakhir.
     *
     * - Barang keluar dijumlahkan per tanggal (1 tanggal = 1 rekap harian).
     * - Diambil N tanggal terakhir yang ada barang keluar. Kalau datanya
     *   kurang dari N, dipakai semua yang ada (aturan cadangan).
     * - D̄ = total keluar ÷ rentang hari, dihitung dari tanggal pertama
     *   sampai tanggal terakhir di antara N rekap itu. Hari tanpa transaksi
     *   DI DALAM rentang tetap dihitung; jeda setelah transaksi terakhir tidak.
     * - D maks = pemakaian harian terbesar di antara N rekap itu.
     *
     * @param  string  $kodeBarang
     * @return array
     */
    public function getDemandStats(string $kodeBarang): array
    {
        $rekapHarian = BarangKeluar::where('kode_barang', $kodeBarang)
            ->selectRaw('DATE(tanggal_keluar) as tanggal, SUM(jumlah_keluar) as total')
            ->groupByRaw('DATE(tanggal_keluar)')
            ->orderByDesc('tanggal')
            ->limit(self::N_REKAP_HARIAN)
            ->get();

        // Belum pernah ada barang keluar sama sekali
        if ($rekapHarian->isEmpty()) {
            return [
                'd_avg'         => 0.0,
                'd_max'         => 0.0,
                'total_outflow' => 0.0,
                'jumlah_rekap'  => 0,
                'rentang_hari'  => 0,
                'tanggal_awal'  => null,
                'tanggal_akhir' => null,
            ];
        }

        // Ubah ke angka dulu supaya perbandingan max() tidak salah
        // (hasil SUM dari database bertipe teks)
        $totals = $rekapHarian->pluck('total')->map(fn ($v) => (float) $v);

        $tanggalAwal  = Carbon::parse($rekapHarian->min('tanggal'));
        $tanggalAkhir = Carbon::parse($rekapHarian->max('tanggal'));
        $rentangHari  = $tanggalAwal->diffInDays($tanggalAkhir) + 1;

        $totalOutflow = $totals->sum();

        return [
            'd_avg'         => round($totalOutflow / $rentangHari, 2),
            'd_max'         => $totals->max(),
            'total_outflow' => $totalOutflow,
            'jumlah_rekap'  => $rekapHarian->count(),
            'rentang_hari'  => $rentangHari,
            'tanggal_awal'  => $tanggalAwal->toDateString(),
            'tanggal_akhir' => $tanggalAkhir->toDateString(),
        ];
    }

    /**
     * Menghitung ADC (Average Daily Consumption) = D̄.
     * Sekarang hanya mengambil d_avg dari getDemandStats(),
     * supaya kode lain yang memanggil fungsi ini tidak perlu diubah.
     *
     * @param  string  $kodeBarang
     * @return float
     */
    public function calculateADC(string $kodeBarang): float
    {
        return $this->getDemandStats($kodeBarang)['d_avg'];
    }

        /**
     * Menghitung Safety Stock, Batas Rendah (ROP), dan Batas Kritis untuk satu barang,
     * lalu menyimpan hasilnya ke tabel stock_thresholds.
     *
     * Safety Stock (SS)  = (D maks × L maks) − (D̄ × L̄)   [Setiawan, 2024]
     * Batas Rendah (ROP) = (D̄ × L̄) + SS                  [Setiawan, 2024; Afrizal et al., 2025]
     * Batas Kritis       = SS   (adaptasi konsep dua batas, Afrizal et al., 2025)
     *
     * D̄ dan D maks dihitung dari 10 hari pemakaian terakhir (getDemandStats()).
     * L̄ (lead_time_days) dan L maks (lead_time_max_days) diisi pengguna per barang.
     *
     * @param  string  $kodeBarang
     * @return array{adc: float, d_max: float, safety_stock: float, low_threshold: float, critical_threshold: float}
     */
    public function calculateAndSaveThreshold(string $kodeBarang): array
    {
        $existing = DB::table('stock_thresholds')
            ->where('item_id', $kodeBarang)
            ->first();

        // Lead time diisi pengguna; default 3 hari.
        // L maks tidak boleh lebih kecil dari L rata-rata.
        $leadTimeDays    = (int) ($existing->lead_time_days ?? 3);
        $leadTimeMaxDays = max($leadTimeDays, (int) ($existing->lead_time_max_days ?? $leadTimeDays));

        $stats = $this->getDemandStats($kodeBarang);
        $dAvg  = $stats['d_avg'];   // D̄
        $dMax  = $stats['d_max'];   // D maks

        $kebutuhanNormal   = $dAvg * $leadTimeDays;      // D̄ × L̄
        $kebutuhanTerburuk = $dMax * $leadTimeMaxDays;   // D maks × L maks

        // Pengaman: safety stock tidak pernah negatif
        $safetyStock       = max(0, $kebutuhanTerburuk - $kebutuhanNormal);
        $lowThreshold      = $kebutuhanNormal + $safetyStock;
        $criticalThreshold = $safetyStock;

        DB::table('stock_thresholds')->updateOrInsert(
            ['item_id' => $kodeBarang],
            [
                'adc'                => $dAvg,
                'd_max'              => $dMax,
                'lead_time_days'     => $leadTimeDays,
                'lead_time_max_days' => $leadTimeMaxDays,
                'safety_stock'       => round($safetyStock, 2),
                'low_threshold'      => round($lowThreshold, 2),
                'critical_threshold' => round($criticalThreshold, 2),
                'calculated_at'      => now(),
            ]
        );

        return [
            'adc'                => $dAvg,
            'd_max'              => $dMax,
            'safety_stock'       => round($safetyStock, 2),
            'low_threshold'      => round($lowThreshold, 2),
            'critical_threshold' => round($criticalThreshold, 2),
        ];
    }

    /**
     * Mengembalikan rincian perhitungan untuk satu barang, dipakai di
     * "Lihat Perhitungan" pada halaman monitoring.
     *
     * Method ini READ-ONLY (tidak mengubah/menyimpan data apa pun), jadi
     * aman dipanggil berulang kali termasuk setiap kali halaman dibuka.
     *
     * @param  string  $kodeBarang
     * @return array
     */
    public function getThresholdBreakdown(string $kodeBarang): array
    {
        $stats     = $this->getDemandStats($kodeBarang);
        $threshold = DB::table('stock_thresholds')->where('item_id', $kodeBarang)->first();

        $leadTimeDays = $threshold->lead_time_days ?? 3;

        return [
            // Data pemakaian (10 hari pemakaian terakhir)
            'total_outflow'      => $stats['total_outflow'],
            'valid_days'         => $stats['rentang_hari'],
            'jumlah_rekap'       => $stats['jumlah_rekap'],
            'tanggal_awal'       => $stats['tanggal_awal'],
            'tanggal_akhir'      => $stats['tanggal_akhir'],

            // Hasil perhitungan yang tersimpan
            'adc'                => $threshold->adc ?? 0,
            'd_max'              => $threshold->d_max ?? 0,
            'lead_time_days'     => $leadTimeDays,
            'lead_time_max_days' => $threshold->lead_time_max_days ?? $leadTimeDays,
            'safety_stock'       => $threshold->safety_stock ?? 0,
            'low_threshold'      => $threshold->low_threshold ?? 0,
            'critical_threshold' => $threshold->critical_threshold ?? 0,

            // SEMENTARA: masih dibaca tampilan lama, dihapus di langkah berikutnya
            'safety_stock_days'  => $threshold->safety_stock_days ?? 1,
            'response_time_days' => $threshold->response_time_days ?? 1,
        ];
    }

    /**
     * Menghitung stok aktual satu item:
     * total barang masuk - total barang keluar (sepanjang riwayat, bukan cuma 30 hari).
     *
     * @param  string  $kodeBarang
     * @return float
     */
    public function getCurrentStock(string $kodeBarang): float
    {
        $totalMasuk = DB::table('barang_masuks')
            ->where('kode_barang', $kodeBarang)
            ->sum('jumlah');

        $totalKeluar = DB::table('barang_keluars')
            ->where('kode_barang', $kodeBarang)
            ->sum('jumlah_keluar');

        return $totalMasuk - $totalKeluar;
    }

    public function classifyStatus(string $kodeBarang): string
    {
        $stokAktual = $this->getCurrentStock($kodeBarang);

        if ($stokAktual <= 0) {
            return 'habis';
        }

        $threshold = DB::table('stock_thresholds')
            ->where('item_id', $kodeBarang)
            ->first();

        if (!$threshold) {
            // Belum pernah dihitung threshold-nya sama sekali.
            // Hitung dulu sekarang supaya klasifikasi tetap bisa jalan.
            $this->calculateAndSaveThreshold($kodeBarang);
            $threshold = DB::table('stock_thresholds')
                ->where('item_id', $kodeBarang)
                ->first();
        }

                if ((float) $threshold->adc === 0.0) {
            // ADC = 0 artinya barang ini BELUM PERNAH keluar sama sekali
            // (ADC dihitung dari 10 rekap harian terakhir, bukan 30 hari kalender).
            // Status minimal Rendah supaya barang baru tetap dipantau.
            return 'rendah';
        }

        if ($stokAktual > $threshold->low_threshold) {
            return 'aman';
        }

        if ($stokAktual > $threshold->critical_threshold) {
            return 'rendah';
        }

        return 'kritis';
    }

    /**
     * Mengevaluasi status stok terkini satu item dan mencatat log HANYA
     * jika statusnya berubah dari record terakhir (sesuai rancangan Fitur 3).
     *
     * @param  string  $kodeBarang
     * @param  string  $triggerSource  'scheduler' | 'manual' - sumber pemicu evaluasi ini
     * @return array{changed: bool, status: string, previous_status: ?string}
     */
    public function evaluateAndLogStatus(string $kodeBarang, string $triggerSource = 'manual'): array
    {
        $currentStatus = $this->classifyStatus($kodeBarang);

        // Ambil log paling baru untuk item ini (kalau ada)
        $lastLog = DB::table('stock_status_logs')
            ->where('item_id', $kodeBarang)
            ->orderByDesc('created_at')
            ->first();

        $previousStatus = $lastLog->current_status ?? null;

        // Kalau status tidak berubah, skip -- tidak perlu simpan log baru
        if ($previousStatus === $currentStatus) {
            return [
                'changed'         => false,
                'status'          => $currentStatus,
                'previous_status' => $previousStatus,
            ];
        }

        $stokAktual = $this->getCurrentStock($kodeBarang);
        $threshold  = DB::table('stock_thresholds')
            ->where('item_id', $kodeBarang)
            ->first();

        // Kalau threshold belum pernah dihitung sama sekali (misal item ini
        // stoknya sudah 0 sejak awal, sehingga classifyStatus() langsung
        // return 'habis' tanpa sempat menghitung threshold), hitung dulu
        // sekarang -- supaya adc_snapshot tidak pernah null.
        if (!$threshold) {
            $this->calculateAndSaveThreshold($kodeBarang);
            $threshold = DB::table('stock_thresholds')
                ->where('item_id', $kodeBarang)
                ->first();
        }

        $logId = DB::table('stock_status_logs')->insertGetId([
            'item_id'            => $kodeBarang,
            'previous_status'    => $previousStatus,
            'current_status'     => $currentStatus,
            'stock_snapshot'     => $stokAktual,
            'adc_snapshot'       => $threshold->adc ?? null,
            // Kolom ini cuma bisa nyimpan 1 angka desimal, jadi kita simpan
            // low_threshold sebagai acuan utama (batas Aman <-> Rendah).
            // critical_threshold tetap bisa dilihat dari tabel stock_thresholds.
            'threshold_snapshot' => $threshold->low_threshold ?? null,
            'trigger_source'     => $triggerSource,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        $this->generateNotification($kodeBarang, $logId, $previousStatus, $currentStatus);

        return [
            'changed'         => true,
            'status'          => $currentStatus,
            'previous_status' => $previousStatus,
        ];
    }

    /**
     * Urutan tingkat keparahan status, dari paling ringan ke paling parah.
     * Dipakai untuk menentukan apakah status "memburuk" atau "membaik".
     */
    private function severityRank(string $status): int
    {
        return match ($status) {
            'aman'   => 0,
            'rendah' => 1,
            'kritis' => 2,
            'habis'  => 3,
            default  => 0,
        };
    }

    /**
     * Memetakan status stok ke level notifikasi.
     * Rendah->Info, Kritis->Warning, Habis->Critical (sesuai rancangan).
     */
    private function levelForStatus(string $status): string
    {
        return match ($status) {
            'rendah' => 'info',
            'kritis' => 'warning',
            'habis'  => 'critical',
            default  => 'info',
        };
    }

    /**
     * Kalimat notifikasi eskalasi (status memburuk) yang mudah dipahami pelaku UMKM.
     * Mis. "Stok Beans sekarang sudah habis" /
     *      "Sebelumnya berstatus Rendah, sekarang Habis. Segera tambah stok."
     * Kode "item #{kode}" tetap dipakai supaya tampilan bisa menggantinya dengan nama barang.
     *
     * @return array{0: string, 1: string}  [judul, pesan]
     */
    public static function kalimatEskalasi(string $kodeBarang, string $previousStatus, string $currentStatus): array
    {
        $keadaan = $currentStatus === 'habis' ? 'sudah habis' : 'hampir habis';

        return [
            "Stok item #{$kodeBarang} sekarang {$keadaan}",
            'Sebelumnya berstatus ' . ucfirst($previousStatus) . ', sekarang ' . ucfirst($currentStatus) . '. Segera tambah stok.',
        ];
    }

    /**
     * Judul & pesan notifikasi untuk DITAMPILKAN: "item #{kode}" diganti nama barang,
     * dan notifikasi eskalasi lama (format "Eskalasi stok ...: Rendah -> Habis")
     * ikut ditampilkan dengan kalimat baru supaya semua notifikasi seragam.
     *
     * @return array{0: string, 1: string}  [judul, pesan]
     */
    public static function teksTampil(object $notif, string $namaBarang): array
    {
        $title   = $notif->title;
        $message = $notif->message;

        if (($notif->type ?? null) === 'escalation'
            && preg_match('/:\s*(\w+)\s*->\s*(\w+)\s*$/', $title, $m)) {
            [$title, $message] = self::kalimatEskalasi(
                (string) $notif->item_id, strtolower($m[1]), strtolower($m[2])
            );
        }

        $needle = 'item #' . $notif->item_id;

        return [
            str_replace($needle, $namaBarang, $title),
            str_replace($needle, $namaBarang, $message),
        ];
    }

    /**
     * Membuat notifikasi berdasarkan perubahan status (initial/escalation/resolution).
     * Dipanggil otomatis dari evaluateAndLogStatus() setiap kali status berubah.
     *
     * @param  string  $kodeBarang
     * @param  int  $stockStatusLogId
     * @param  string|null  $previousStatus
     * @param  string  $currentStatus
     * @return array|null  null kalau tidak ada notifikasi yang dibuat
     */
    public function generateNotification(
        string $kodeBarang,
        int $stockStatusLogId,
        ?string $previousStatus,
        string $currentStatus
    ): ?array {
        $isFirstEverStatus = $previousStatus === null || $previousStatus === 'aman';
        $isImproving = !$isFirstEverStatus
            && $this->severityRank($currentStatus) < $this->severityRank($previousStatus);
        $isWorsening = !$isFirstEverStatus
            && $this->severityRank($currentStatus) > $this->severityRank($previousStatus);

        if ($isImproving) {
            $type  = 'resolution';
            $level = 'info';
            $isResolved = $currentStatus === 'aman';
            $title = $isResolved
                ? "Stok item #{$kodeBarang} kembali Aman"
                : "Stok item #{$kodeBarang} membaik menjadi " . ucfirst($currentStatus);
            $message = "Status stok item #{$kodeBarang} berubah dari {$previousStatus} menjadi {$currentStatus}.";
        } elseif ($isFirstEverStatus && $currentStatus !== 'aman') {
            $type  = 'initial';
            $level = $this->levelForStatus($currentStatus);
            $isResolved = false;
            $title = "Peringatan stok item #{$kodeBarang}: " . ucfirst($currentStatus);
            $message = "Status stok item #{$kodeBarang} terdeteksi {$currentStatus}.";
        } elseif ($isWorsening) {
            $type  = 'escalation';
            $level = $this->levelForStatus($currentStatus);
            $isResolved = false;
            [$title, $message] = self::kalimatEskalasi($kodeBarang, $previousStatus, $currentStatus);
        } else {
            // Status baru = 'aman' dan sebelumnya juga sudah 'aman' (harusnya
            // tidak pernah sampai sini karena evaluateAndLogStatus sudah skip
            // kalau status tidak berubah), atau kasus lain yang tidak dikenali.
            return null;
        }

        $notificationId = DB::table('stock_notifications')->insertGetId([
            'item_id'             => $kodeBarang,
            'stock_status_log_id' => $stockStatusLogId,
            'type'                => $type,
            'level'               => $level,
            'title'               => $title,
            'message'             => $message,
            'is_resolved'         => $isResolved,
            'last_sent_at'        => now(),
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        $this->deliverNotification($notificationId, $kodeBarang);

        return [
            'id'    => $notificationId,
            'type'  => $type,
            'level' => $level,
        ];
    }

    /**
     * Mengecek semua item yang statusnya Kritis/Habis dan SUDAH LAMA
     * (lebih dari 5 hari) tidak berubah, lalu mengirim notifikasi 'reminder'
     * jika reminder terakhir untuk item itu sudah lebih dari 2 hari lalu.
     *
     * Dipanggil secara periodik lewat scheduler (bukan reaktif seperti
     * initial/escalation/resolution).
     *
     * @return array  daftar item yang baru saja dikirimi reminder
     */
    public function checkAndSendReminders(): array
    {
        $reminderThresholdDays = 5;
        $reminderIntervalDays  = 2;
        $sent = [];

        // Ambil log status terbaru untuk tiap item yang statusnya Kritis/Habis
        $latestLogs = DB::table('stock_status_logs as sl1')
            ->whereIn('current_status', ['kritis', 'habis'])
            ->whereRaw('sl1.created_at = (
                select max(sl2.created_at) from stock_status_logs sl2
                where sl2.item_id = sl1.item_id
            )')
            ->get();

        foreach ($latestLogs as $log) {
            $daysSinceChange = Carbon::parse($log->created_at)->diffInDays(now());

            if ($daysSinceChange < $reminderThresholdDays) {
                continue; // belum cukup lama, skip
            }

            $lastNotification = DB::table('stock_notifications')
                ->where('item_id', $log->item_id)
                ->orderByDesc('last_sent_at')
                ->first();

            if ($lastNotification) {
                $daysSinceLastSent = Carbon::parse($lastNotification->last_sent_at)->diffInDays(now());
                if ($daysSinceLastSent < $reminderIntervalDays) {
                    continue; // belum waktunya reminder berikutnya
                }
            }

            $level = $this->levelForStatus($log->current_status);

            $notificationId = DB::table('stock_notifications')->insertGetId([
                'item_id'             => $log->item_id,
                'stock_status_log_id' => $log->id,
                'type'                => 'reminder',
                'level'               => $level,
                'title'               => "Pengingat: item #{$log->item_id} masih " . ucfirst($log->current_status),
                'message'             => "Status stok item #{$log->item_id} masih {$log->current_status} sejak {$daysSinceChange} hari lalu.",
                'is_resolved'         => false,
                'last_sent_at'        => now(),
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            $sent[] = [
                'item_id'         => $log->item_id,
                'notification_id' => $notificationId,
            ];

            $this->deliverNotification($notificationId, (string) $log->item_id);
        }

        return $sent;
    }

    public function deliverNotification(int $notificationId, string $kodeBarang): array
    {
        $channelsDelivered = [];

        // In-app selalu berhasil, tanpa syarat -- tidak ada mekanisme
        // "gagal" untuk channel ini karena cuma catat ke database sendiri.
        DB::table('notification_deliveries')->insert([
            'notification_id' => $notificationId,
            'channel'         => 'in_app',
            'status'          => 'sent',
            'delivered_at'    => now(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
        $channelsDelivered[] = 'in_app';

        // Cek preferensi email pemilik barang.
        $item = DB::table('items')->where('kode_barang', $kodeBarang)->first();
        $user = $item ? DB::table('users')->where('id', $item->user_id)->first() : null;

        if (!$this->skipEmail && $user && $user->email_notifications_enabled && $user->email) {
            // Catat dulu sebagai 'pending' SEBELUM benar-benar mengirim.
            $deliveryId = DB::table('notification_deliveries')->insertGetId([
                'notification_id' => $notificationId,
                'channel'         => 'email',
                'status'          => 'pending',
                'delivered_at'    => null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            try {
                $notification = DB::table('stock_notifications')->where('id', $notificationId)->first();
                $threshold    = DB::table('stock_thresholds')->where('item_id', $kodeBarang)->first();

                Mail::to($user->email)->send(new StockNotificationMail(
                    namaBarang: $item->nama_barang,
                    kodeBarang: $kodeBarang,
                    level: $notification->level,
                    type: $notification->type,
                    title: $notification->title,
                    pesanNotifikasi: $notification->message,
                    stokAktual: $this->getCurrentStock($kodeBarang),
                    lowThreshold: $threshold->low_threshold ?? null,
                    criticalThreshold: $threshold->critical_threshold ?? null,
                ));

                DB::table('notification_deliveries')
                    ->where('id', $deliveryId)
                    ->update([
                        'status'       => 'sent',
                        'delivered_at' => now(),
                        'updated_at'   => now(),
                    ]);

                $channelsDelivered[] = 'email';
            } catch (\Throwable $e) {
                DB::table('notification_deliveries')
                    ->where('id', $deliveryId)
                    ->update([
                        'status'         => 'failed',
                        'failure_reason' => $e->getMessage(),
                        'updated_at'     => now(),
                    ]);
                // Tidak throw ulang -- lihat catatan di docblock method ini.
            }
        }

        return $channelsDelivered;
    }
    /**
     * Dipakai setelah transaksi barang masuk/keluar: hitung ulang threshold dan
     * evaluasi status satu barang, TANPA mengirim email (supaya proses simpan
     * transaksi tidak tertahan SMTP). Notifikasi in-app tetap dibuat.
     */
    private bool $skipEmail = false;

    public function evaluateWithoutEmail(string $kodeBarang, string $triggerSource = 'transaksi'): array
    {
        $this->skipEmail = true;
        try {
            $this->calculateAndSaveThreshold($kodeBarang);
            return $this->evaluateAndLogStatus($kodeBarang, $triggerSource);
        } finally {
            $this->skipEmail = false;
        }
    }

}
