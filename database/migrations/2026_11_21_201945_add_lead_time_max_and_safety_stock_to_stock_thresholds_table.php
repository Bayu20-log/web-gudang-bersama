<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Revisi rumus threshold (arahan pembimbing, Nov 2026):
 * Safety Stock = (D maks × L maks) − (D̄ × L̄)   [Setiawan, 2024]
 *
 * Menambah kolom:
 * - d_max              : pemakaian harian terbesar dari 10 hari pemakaian terakhir
 * - lead_time_max_days : lead time paling lama (input manual pengguna)
 * - safety_stock       : hasil perhitungan safety stock (jumlah barang)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_thresholds', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_thresholds', 'd_max')) {
                $table->decimal('d_max', 10, 2)->default(0)->after('adc');
            }
            if (!Schema::hasColumn('stock_thresholds', 'lead_time_max_days')) {
                $table->unsignedInteger('lead_time_max_days')->default(3)->after('lead_time_days');
            }
            if (!Schema::hasColumn('stock_thresholds', 'safety_stock')) {
                $table->decimal('safety_stock', 10, 2)->default(0)->after('low_threshold');
            }
        });

        // Barang yang sudah punya konfigurasi: L maks disamakan dengan lead time sekarang,
        // supaya aturan L maks >= L rata-rata langsung terpenuhi.
        DB::table('stock_thresholds')->update([
            'lead_time_max_days' => DB::raw('lead_time_days'),
        ]);
    }

    public function down(): void
    {
        Schema::table('stock_thresholds', function (Blueprint $table) {
            foreach (['d_max', 'lead_time_max_days', 'safety_stock'] as $kolom) {
                if (Schema::hasColumn('stock_thresholds', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};
