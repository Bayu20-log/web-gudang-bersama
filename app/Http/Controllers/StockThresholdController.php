<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\AdaptiveThresholdService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockThresholdController extends Controller
{
    /**
     * Menyimpan konfigurasi manual lead time untuk satu item:
     * - lead_time_days     : lead time rata-rata / biasanya (L̄)
     * - lead_time_max_days : lead time paling lama (L maks)
     * lalu langsung memicu perhitungan ulang Safety Stock, Batas Rendah (ROP),
     * dan Batas Kritis memakai nilai baru tersebut.
     *
     * Lead time diisi manual karena RAKSAKTI tidak mencatat tanggal pemesanan
     * ke supplier, sehingga tidak bisa dihitung otomatis dari data transaksi.
     *
     * Sengaja dipisah dari ItemController@update milik Bayu supaya:
     * - perubahan pada form Info Barang tidak menyenggol logic threshold ini
     * - kalau salah satu form gagal validasi, form yang lain tidak ikut terdampak
     */
    public function update(Request $request, Item $item, AdaptiveThresholdService $thresholdService)
    {
        // Pastikan user hanya bisa mengonfigurasi item miliknya sendiri,
        // konsisten dengan pengecekan yang sama di ItemController.
        if ($item->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $rules = [
            'lead_time_days'     => 'required|integer|min:1|max:365',
            'lead_time_max_days' => 'required|integer|min:1|max:365|gte:lead_time_days',
        ];

        $messages = [
            'lead_time_days.required'     => 'Lead time biasanya wajib diisi.',
            'lead_time_days.min'          => 'Lead time biasanya minimal 1 hari.',
            'lead_time_days.max'          => 'Lead time biasanya maksimal 365 hari.',
            'lead_time_max_days.required' => 'Lead time paling lama wajib diisi.',
            'lead_time_max_days.min'      => 'Lead time paling lama minimal 1 hari.',
            'lead_time_max_days.max'      => 'Lead time paling lama maksimal 365 hari.',
            'lead_time_max_days.gte'      => 'Lead time paling lama tidak boleh lebih kecil dari lead time biasanya.',
        ];

        $validated = $request->validate($rules, $messages);

        // Simpan hanya kolom konfigurasi manual. Kolom hasil hitungan (adc,
        // d_max, safety_stock, low_threshold, critical_threshold, calculated_at)
        // SENGAJA tidak disentuh di sini -- updateOrInsert() akan membiarkan
        // kolom lain apa adanya kalau baris sudah ada, sesuai perilaku Laravel.
        DB::table('stock_thresholds')->updateOrInsert(
            ['item_id' => $item->kode_barang],
            [
                'lead_time_days'     => $validated['lead_time_days'],
                'lead_time_max_days' => $validated['lead_time_max_days'],
            ]
        );

        // Langsung hitung ulang threshold memakai konfigurasi baru, supaya
        // pengguna tidak perlu menunggu evaluasi berikutnya untuk melihat efeknya.
        $thresholdService->calculateAndSaveThreshold($item->kode_barang);

        // Kalau form ini dibuka lewat link "Edit Threshold" di halaman
        // /stock-notifications, balik ke halaman itu setelah Simpan.
        // Selain itu (alur normal dari menu Barang), tetap kembali ke tab ini.
        if ($request->input('from') === 'stock-notifications') {
            return redirect()
                ->route('stock-notifications.index')
                ->with('success', 'Konfigurasi threshold berhasil diperbarui.');
        }

        return redirect()
            ->to(route('item.edit', $item->kode_barang) . '#konfigurasi-threshold')
            ->with('success_threshold', 'Konfigurasi threshold berhasil diperbarui.');
    }
}