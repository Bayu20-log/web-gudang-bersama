<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Prediksi - {{ $prediksi->item->nama_barang ?? '-' }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 10pt; color: #000; }

        /* --- KOP SURAT FORMAL --- */
        .kop-surat-container { width: 100%; padding-bottom: 6px; }
        .kop-surat-wrapper { border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo { width: 15%; text-align: left; vertical-align: middle; }

        /* Foto dibuat bulat dan proporsional */
        .kop-logo img { width: 80px; height: 80px; object-fit: cover; border-radius: 50%; }

        .kop-text { width: 70%; text-align: center; vertical-align: middle; }
        .kop-text h1 { margin: 0; font-size: 26pt; color: #f97316; letter-spacing: 1px; font-weight: bold; text-transform: uppercase; }
        .kop-text h3 { margin: 3px 0; font-size: 12pt; color: #000; font-weight: bold; text-transform: uppercase; }
        .kop-text p { margin: 2px 0; color: #000; font-size: 10pt; }
        .kop-spacer { width: 15%; }

        h2 { text-align: center; font-size: 14pt; margin-bottom: 5px; color: #000; text-transform: uppercase; font-weight: bold; }
        .periode { text-align: center; margin-top: 0; margin-bottom: 20px; font-size: 10pt; color: #000; }
        .periode span { display: block; margin-top: 3px; }

        .section-title { font-size: 10pt; font-weight: bold; text-transform: uppercase; margin: 0 0 6px; }

        .table-data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-data th, .table-data td { border: 1px solid #000; padding: 8px 5px; text-align: center; }
        .table-data th { background-color: #fff; color: #000; text-transform: uppercase; font-size: 9pt; font-weight: bold; }
        .table-data .text-left { text-align: left; padding-left: 10px; }

        .filters { font-size: 9pt; background-color: #fff; padding: 12px; border: 1px solid #000; color: #000; line-height: 1.6; text-align: justify; }
        .footer { text-align: right; margin-top: 30px; font-size: 9pt; font-style: italic; color: #000; }
    </style>
</head>
<body>

    @php
        // ===== Tingkat Akurasi =====
        $mapeValue = $selectedResult->mase_atau_wape ?? null;
        $akurasiLabel = null;
        $akurasiDesc = null;

        if ($mapeValue !== null) {
            if ($mapeValue < 10) {
                $akurasiLabel = 'Sangat Akurat';
                $akurasiDesc = 'Prediksi ini sangat bisa diandalkan, rata-rata melesetnya kecil sekali.';
            } elseif ($mapeValue < 20) {
                $akurasiLabel = 'Akurat';
                $akurasiDesc = 'Prediksi ini cukup bisa diandalkan untuk dijadikan acuan stok.';
            } elseif ($mapeValue < 50) {
                $akurasiLabel = 'Cukup Akurat';
                $akurasiDesc = 'Prediksi ini masih wajar dipakai, tapi sebaiknya tetap dicek ulang berkala.';
            } else {
                $akurasiLabel = 'Tidak Akurat';
                $akurasiDesc = 'Prediksi ini kurang bisa diandalkan, jangan dijadikan satu-satunya acuan.';
            }
        }

        // ===== Satuan barang (sesuaikan nama kolom kalau di tabel satuanmu beda) =====
        $satuanRaw = $prediksi->item->satuan ?? null;
        $satuan = is_object($satuanRaw)
            ? ($satuanRaw->nama_satuan ?? $satuanRaw->nama ?? null)
            : $satuanRaw;
        $satuan = $satuan ?: '-';

        // ===== Ringkasan =====
        $totalPrediksi = $forecastValues->sum('predicted_requirement');
        $totalBulat = (int) ceil($totalPrediksi); // dibulatkan ke atas, sama seperti halaman detail
        $rataRata = $forecastValues->count() > 0 ? $totalPrediksi / $forecastValues->count() : 0;
        $tanggalMulai = $forecastValues->min('forecast_date');
        $tanggalSelesai = $forecastValues->max('forecast_date');
    @endphp

    <!-- KOP SURAT -->
    <div class="kop-surat-wrapper">
        <div class="kop-surat-container">
            <table class="kop-table">
                <tr>
                    <td class="kop-logo">
                        <!-- Memanggil foto profil user, fallback ke logo default jika belum ada -->
                        @if(Auth::check() && Auth::user()->photo)
                            <img src="{{ public_path(Auth::user()->photo) }}" alt="Foto Profil">
                        @else
                            <img src="{{ public_path('images/logo_or.png') }}" alt="Logo Default">
                        @endif
                    </td>
                    <td class="kop-text">
                        <!-- Mengambil nama toko dan detail kontak dari profil user -->
                        <h1>{{ Auth::check() ? strtoupper(Auth::user()->nama_toko) : 'NAMA TOKO' }}</h1>
                        <h3>Sistem Informasi Manajemen Gudang & Logistik Terpadu</h3>
                        <p>{{ Auth::check() ? Auth::user()->alamat_toko : 'Alamat Toko Belum Diatur' }}</p>
                        <p>
                            Email: {{ Auth::check() ? Auth::user()->email : '-' }} |
                            Telp: {{ (Auth::check() && Auth::user()->phone) ? Auth::user()->phone : '-' }}
                        </p>
                    </td>
                    <td class="kop-spacer"></td>
                </tr>
            </table>
        </div>
    </div>
    <!-- END KOP SURAT -->

    <h2>Laporan Hasil Prediksi Kebutuhan Barang</h2>
    <p class="periode">
        Periode Data:
        <strong>{{ \Carbon\Carbon::parse($prediksi->data_start)->format('d M Y') }}</strong>
        s/d
        <strong>{{ \Carbon\Carbon::parse($prediksi->data_end)->format('d M Y') }}</strong>
        <span>No. Laporan: RAK/PRD/{{ str_pad($prediksi->id, 4, '0', STR_PAD_LEFT) }}/{{ now()->format('m/Y') }}</span>
    </p>

    {{-- ================= 1. INFORMASI PREDIKSI ================= --}}
    <p class="section-title">1. Informasi Prediksi</p>
    <table class="table-data">
        <tbody>
            <tr>
                <th class="text-left" style="width: 30%;">Item</th>
                <td class="text-left"><strong>{{ $prediksi->item->kode_barang ?? '-' }} - {{ $prediksi->item->nama_barang ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th class="text-left">Satuan</th>
                <td class="text-left">{{ $satuan }}</td>
            </tr>
            <tr>
                <th class="text-left">Frekuensi</th>
                <td class="text-left">{{ ucfirst($prediksi->frequency) }}</td>
            </tr>
            <tr>
                <th class="text-left">Horizon Prediksi</th>
                <td class="text-left">{{ $prediksi->horizon }} hari ke depan</td>
            </tr>
            <tr>
                <th class="text-left">Model Terpilih</th>
                <td class="text-left">{{ $prediksi->selected_model }}</td>
            </tr>
            <tr>
                <th class="text-left">Metrik Seleksi</th>
                <td class="text-left">{{ $prediksi->selection_metric }}</td>
            </tr>
            @if($akurasiLabel)
                <tr>
                    <th class="text-left">Tingkat Akurasi</th>
                    <td class="text-left">
                        <strong>{{ $akurasiLabel }}</strong> (MAPE {{ number_format($mapeValue, 1, ',', '.') }}%)<br>
                        {{ $akurasiDesc }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- ================= 2. RINCIAN HASIL PREDIKSI ================= --}}
    <p class="section-title">2. Rincian Hasil Prediksi ({{ $prediksi->selected_model }})</p>
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 24%;">Tanggal</th>
                <th style="width: 14%;">Langkah</th>
                <th style="width: 24%;">Prediksi Kebutuhan</th>
                <th style="width: 19%;">Aktual</th>
                <th style="width: 19%;">Selisih</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($forecastValues as $fv)
                @php
                    // Semua angka dibulatkan; selisih dihitung dari angka yang sudah dibulatkan
                    $selisih = $fv->actual_quantity_out !== null
                        ? round($fv->actual_quantity_out) - round($fv->predicted_requirement)
                        : null;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($fv->forecast_date)->format('d M Y') }}</td>
                    <td>t+{{ $fv->horizon_step }}</td>
                    <td style="font-weight: bold;">{{ number_format($fv->predicted_requirement, 0, ',', '.') }}</td>
                    <td>{{ $fv->actual_quantity_out !== null ? number_format($fv->actual_quantity_out, 0, ',', '.') : '-' }}</td>
                    <td style="font-weight: bold;">
                        @if($selisih !== null)
                            {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ================= 3. RINGKASAN HASIL PREDIKSI ================= --}}
    <p class="section-title">3. Ringkasan Hasil Prediksi</p>
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 33%;">Total Kebutuhan (Unit)</th>
                <th style="width: 33%;">Rata-rata per Hari</th>
                <th style="width: 34%;">Periode Prediksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="font-weight: bold; font-size: 11pt;">{{ number_format($totalBulat, 0, ',', '.') }}</td>
                <td style="font-weight: bold; font-size: 11pt;">{{ number_format($rataRata, 2, ',', '.') }}</td>
                <td>
                    @if($tanggalMulai && $tanggalSelesai)
                        {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    {{-- ================= CATATAN ================= --}}
    <div class="filters">
        <strong>Catatan:</strong><br>
        Laporan ini disusun secara otomatis oleh sistem RAKSAKTI berdasarkan data historis transaksi
        barang keluar. Laporan ini dapat dijadikan salah satu acuan dalam pengambilan keputusan
        pengadaan dan pengelolaan stok, dengan tetap mempertimbangkan kondisi dan kebijakan usaha
        yang berlaku.
    </div>

    <div class="footer">
        Dicetak oleh <strong>{{ $username ?? (Auth::check() ? Auth::user()->name : '-') }}</strong>
        pada <strong>{{ $tanggalCetak ?? now()->format('d M Y H:i') }}</strong>
    </div>

</body>
</html>
