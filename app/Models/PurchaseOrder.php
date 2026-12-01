<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    // SESUAIKAN kalau model Barang Masuk-mu beda nama / kolom catatannya beda.
    // Status PO otomatis jadi "sudah masuk BM" kalau ada Barang Masuk yang catatannya memuat kode PO
    // (catatan itu terisi otomatis saat klik Realisasikan).
    const BM_MODEL   = \App\Models\BarangMasuk::class;
    const BM_CATATAN = 'catatan';

    protected $fillable = [
        'kode_po', 'prediksi_id', 'kode_barang', 'pemasok', 'jumlah',
        'harga_beli', 'total_harga', 'tanggal_pemesanan', 'catatan',
        'status', 'direalisasi_at',
    ];

    protected $casts = [
        'tanggal_pemesanan' => 'date',
        'direalisasi_at'    => 'datetime',
        'harga_beli'        => 'float',
        'total_harga'       => 'float',
    ];

    // Sesuaikan Item::class kalau nama model barangmu beda
    public function item()
    {
        return $this->belongsTo(Item::class, 'kode_barang', 'kode_barang');
    }

    // Satuan bisa berupa kolom string atau relasi (logikanya sama dengan PDF prediksi)
    public static function satuanOf($item): string
    {
        $raw = $item->satuan ?? null;
        $s = is_object($raw) ? ($raw->nama_satuan ?? $raw->nama ?? null) : $raw;
        return $s ?: '-';
    }

    public function getSatuanAttribute(): string
    {
        return self::satuanOf($this->item);
    }

    /** Daftar nama pemasok dari Master Data (kalau model Pemasok ada), supaya sama persis dengan form Barang Masuk. */
    public static function pemasokOptions(): array
    {
        $class = '\\App\\Models\\Pemasok';
        if (!class_exists($class)) {
            return [];
        }
        try {
            return $class::all()
                ->map(fn ($p) => $p->nama_pemasok ?? $p->nama ?? $p->nama_supplier ?? $p->name ?? null)
                ->filter()->unique()->sort()->values()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** Cek ke Barang Masuk: kalau sudah ada yang berasal dari PO ini, tandai PO sebagai sudah masuk BM. */
    public function syncRealisasi(): bool
    {
        if ($this->sudah_realisasi) {
            return true;
        }
        $class = self::BM_MODEL;
        if (!class_exists($class)) {
            return false;
        }
        try {
            $bm = $class::where(self::BM_CATATAN, 'like', '%' . $this->kode_po . '%')->first();
        } catch (\Throwable $e) {
            return false;
        }
        if (!$bm) {
            return false;
        }
        $this->update([
            'status'         => 'direalisasi',
            'direalisasi_at' => $bm->created_at ?? now(),
        ]);
        return true;
    }

    public function getSudahRealisasiAttribute(): bool
    {
        return $this->status === 'direalisasi';
    }
}