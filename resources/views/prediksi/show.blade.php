@extends('layouts.app')
@section('content')
<style>
    body { padding-top: 40px; }
    .btn-orange { background-color: #f97316; color: #fff; border: none; transition: 0.3s; }
    .btn-orange:hover { background-color: #ea580c; color: #fff; }
    .btn-outline-dark { border: 1px solid #1e293b; color: #1e293b; transition: 0.3s; background: transparent; }
    .btn-outline-dark:hover { background-color: #1e293b; color: #fff; }

    .container-laporan { max-width: 1200px; margin: auto; padding: 30px 20px; font-family: 'Segoe UI', sans-serif; color: #1f2937; }
    .header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .header .item-sub { font-size: 13px; color: #6b7280; font-weight: 400; display: block; margin-top: 2px; }

    /* ===== Card umum ===== */
    .pc-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 20px 24px; margin-bottom: 22px; }

    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px; }
    .info-grid .label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; color: #94a3b8; margin-bottom: 3px; font-weight: 600; }
    .info-grid .value { font-size: 15px; font-weight: 600; color: #1e293b; }

    /* ===== Badge model ===== */
    .badge-model { padding: 4px 11px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #fff; letter-spacing: 0.02em; display: inline-block; }
    .badge-ses { background-color: #10b981; }
    .badge-hwes { background-color: #8b5cf6; }
    .badge-arima { background-color: #f59e0b; }

    /* ===== Ringkasan ===== */
    .summary-card {
        background: #1e293b; border-bottom: 4px solid #f97316; border-radius: 12px;
        padding: 24px 26px; margin-bottom: 24px; color: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.12); position: relative; overflow: hidden;
    }
    .summary-card::before {
        content: ''; position: absolute; top: -40px; right: -40px; width: 150px; height: 150px;
        background: rgba(249, 115, 22, 0.12); border-radius: 50%;
    }
    .summary-heading { font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.8; margin-bottom: 4px; font-weight: 600; position: relative; }
    .summary-title { font-size: 15px; margin-bottom: 18px; position: relative; }
    .summary-stats { display: flex; flex-wrap: wrap; gap: 12px; position: relative; z-index: 1; }
    .summary-stat {
        background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15);
        border-radius: 10px; padding: 14px 18px; flex: 1 1 150px;
    }
    .summary-stat .summary-number { font-size: 26px; font-weight: 800; line-height: 1.1; }
    .summary-stat .summary-unit { font-size: 12px; opacity: 0.85; margin-top: 3px; }
    .summary-stat-highlight { background: #f97316; border-color: #fdba74; box-shadow: 0 4px 14px rgba(249,115,22,0.35); }
    .summary-stat-highlight .summary-unit { opacity: 1; font-weight: 700; }
    .summary-note {
        margin-top: 18px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.2);
        font-size: 13px; line-height: 1.6; opacity: 0.92; position: relative; z-index: 1;
    }

    /* ===== Judul section ===== */
    .section-title { font-size: 17px; font-weight: 700; margin: 30px 0 14px; color: #1e293b; display: flex; align-items: center; gap: 8px; }
    .section-title::before { content: ''; width: 4px; height: 18px; background: #f97316; border-radius: 4px; display: inline-block; }

    .info-btn {
        width: 20px; height: 20px; border-radius: 50%; border: 1px solid #cbd5e1; background: #fff;
        color: #64748b; font-weight: 800; font-size: 12px; font-family: Georgia, 'Times New Roman', serif;
        font-style: italic; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
        padding: 0; line-height: 1; transition: 0.15s; flex-shrink: 0;
    }
    .info-btn:hover { background: #fff7ed; color: #f97316; border-color: #fdba74; }

    .note-box {
        background: #fff7ed; border: 1px solid #fed7aa; border-radius: 10px;
        padding: 13px 15px; font-size: 13px; color: #9a3412; margin-bottom: 16px; line-height: 1.6;
    }

    /* ===== Chart ===== */
    .chart-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 10px; }
    .chart-box { position: relative; height: 340px; }

    /* ===== Badge akurasi (MAPE, Lewis 1982) ===== */
    .accuracy-badge { display: flex; align-items: center; gap: 16px; border-radius: 12px; padding: 18px 22px; margin: 22px 0; border: 1px solid transparent; flex-wrap: wrap; }
    .accuracy-icon { font-size: 28px; line-height: 1; }
    .accuracy-text { flex: 1; min-width: 200px; }
    .accuracy-label { font-size: 16px; font-weight: 800; margin-bottom: 3px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .accuracy-desc { font-size: 13px; opacity: 0.9; line-height: 1.5; }
    .accuracy-mape { font-size: 13px; font-weight: 700; padding: 6px 12px; border-radius: 20px; background: rgba(255,255,255,0.7); white-space: nowrap; }
    .akurasi-sangat-akurat { background: #ecfdf5; border-color: #a7f3d0; }
    .akurasi-sangat-akurat .accuracy-label { color: #047857; }
    .akurasi-sangat-akurat .accuracy-desc { color: #065f46; }
    .akurasi-akurat { background: #eff6ff; border-color: #bfdbfe; }
    .akurasi-akurat .accuracy-label { color: #1d4ed8; }
    .akurasi-akurat .accuracy-desc { color: #1e40af; }
    .akurasi-cukup-akurat { background: #fffbeb; border-color: #fde68a; }
    .akurasi-cukup-akurat .accuracy-label { color: #b45309; }
    .akurasi-cukup-akurat .accuracy-desc { color: #92400e; }
    .akurasi-tidak-akurat { background: #fef2f2; border-color: #fecaca; }
    .akurasi-tidak-akurat .accuracy-label { color: #b91c1c; }
    .akurasi-tidak-akurat .accuracy-desc { color: #991b1b; }

    /* ===== Tabel (gaya sama dengan index) ===== */
    .table-wrapper { width: 100%; overflow-x: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; }
    .table-wrapper.scroll-y { max-height: 480px; overflow-y: auto; }
    .table-wrapper table { width: 100%; border-collapse: collapse; }
    .table-wrapper th, .table-wrapper td { padding: 14px 18px; text-align: center; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-size: 14px; }
    .table-wrapper th { background-color: #1e293b !important; color: #fff !important; font-weight: 600; white-space: nowrap; border-bottom: 4px solid #f97316; letter-spacing: 0.5px; position: sticky; top: 0; z-index: 2; }
    .table-wrapper tbody tr:hover { background-color: #f8fafc; }
    .table-wrapper td.text-left { text-align: left; }
    .row-selected, .row-selected:hover { background-color: #fff7ed !important; }

    .rincian-step { display: inline-block; margin-left: 6px; font-size: 11px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 10px; vertical-align: middle; }
    .rincian-pred-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 700; background: #fff7ed; color: #ea580c; }
    .rincian-actual-badge, .rincian-selisih-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    .rincian-actual-done { background: #ecfdf5; color: #047857; }
    .rincian-actual-pending { background: #f1f5f9; color: #94a3b8; font-weight: 600; }
    .rincian-selisih-plus { background: #ecfdf5; color: #047857; }
    .rincian-selisih-minus { background: #fef2f2; color: #b91c1c; }

    /* ===== Kartu versi HP ===== */
    .rc-list { display: flex; flex-direction: column; gap: 10px; }
    .rc-card {
        background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 14px 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px;
        border-left: 4px solid #f97316;
    }
    .rc-card.selected { background: #fff7ed; }
    .rc-title { font-weight: 700; color: #1e293b; font-size: 14px; }
    .rc-sub { font-size: 12px; color: #6b7280; margin-top: 4px; }
    .rc-metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 4px 14px; margin-top: 8px; font-size: 12px; color: #4b5563; }
    .rc-metrics b { color: #1e293b; }

    /* ===== Accordion (details) ===== */
    .section-accordion { margin: 30px 0 14px; }
    .section-accordion > summary {
        list-style: none; cursor: pointer; display: flex; align-items: center; justify-content: space-between;
        user-select: none; background: #fff; border-radius: 12px; padding: 14px 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .section-accordion > summary::-webkit-details-marker { display: none; }
    .section-accordion .stitle { font-size: 16px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px; }
    .section-accordion .stitle::before { content: ''; width: 4px; height: 18px; background: #f97316; border-radius: 4px; display: inline-block; }
    .section-accordion .chevron { color: #94a3b8; font-size: 13px; transition: transform 0.2s ease; }
    .section-accordion[open] > summary .chevron { transform: rotate(180deg); }
    .section-accordion-body { margin-top: 16px; }

    .metric-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 14px; margin-bottom: 14px; }
    .metric-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 18px 16px; text-align: center; border-bottom: 3px solid #f97316; }
    .metric-label { font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; color: #94a3b8; font-weight: 600; }
    .metric-value { font-size: 24px; font-weight: 800; color: #1e293b; margin-top: 6px; }

    .small-toggle > summary { cursor: pointer; font-size: 13px; font-weight: 600; color: #f97316; padding: 6px 0; list-style: none; }
    .small-toggle > summary::-webkit-details-marker { display: none; }
    .small-toggle .accordion-body { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 18px 20px; margin-top: 8px; }

    .explain-item { margin-bottom: 16px; }
    .explain-item:last-child { margin-bottom: 0; }
    .explain-title { font-weight: 700; font-size: 13.5px; color: #1e293b; margin-bottom: 4px; }
    .explain-desc { font-size: 13px; color: #4b5563; line-height: 1.6; }

    /* ===== Modal ===== */
    .modal-content { border-radius: 14px; border: none; }
    .modal-header { border-bottom: 2px solid #f97316; }
    .modal-title { font-size: 16px; font-weight: 800; color: #1e293b; }
    .modal-body p { font-size: 13px; color: #374151; line-height: 1.65; }
    .modal-body table { width: 100%; border-collapse: collapse; margin: 10px 0; }
    .modal-body th, .modal-body td { padding: 8px 10px; font-size: 12.5px; text-align: left; border-bottom: 1px solid #f1f5f9; }
    .modal-body th { color: #94a3b8; font-weight: 700; text-transform: uppercase; font-size: 11px; }
    .modal-body tr.row-highlight { background: #fff7ed; font-weight: 700; }

    /* ===== Tampilan HP ===== */
    @media (max-width: 767.98px) {
        .container-laporan { padding: 15px 10px; }
        .header .btn { flex: 1; }
        .pc-card { padding: 16px; }
        .info-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .info-grid .col-full { grid-column: 1 / -1; }
        .summary-card { padding: 20px 18px; }
        .summary-stat { flex: 1 1 100%; }
        .summary-stat .summary-number { font-size: 24px; }
        .chart-card { padding: 12px; }
        .chart-box { height: 260px; }
        .accuracy-badge { padding: 16px; }
        .metric-cards { grid-template-columns: repeat(2, 1fr); }
    }
</style>

@php
    $badgeFor = fn($model) => match($model) {
        'SES' => 'badge-ses', 'HWES' => 'badge-hwes', 'ARIMA' => 'badge-arima', default => 'badge-ses',
    };
    $totalPrediksi = $forecastValues->sum('predicted_requirement');
    $totalBulat = (int) ceil($totalPrediksi); // dibulatkan ke atas, dipakai di ringkasan & tombol Buat PO
    $rataRata = $forecastValues->count() > 0 ? $totalPrediksi / $forecastValues->count() : 0;
    $tanggalMulai = $forecastValues->min('forecast_date');
    $tanggalSelesai = $forecastValues->max('forecast_date');

    // Satuan mengikuti item yang diprediksi (cadangan "unit" kalau item/satuannya kosong)
    $satuan = ($prediksi->item ? \App\Models\PurchaseOrder::satuanOf($prediksi->item) : null) ?: 'unit';

    // Parameter model: angka dibulatkan 1 desimal, pakai koma (alpha, beta, gamma)
    $formatParams = function ($raw) {
        $p = is_array($raw) ? $raw : (json_decode($raw, true) ?? []);
        return collect($p)
            ->map(fn($v, $k) => $k . ' ' . (is_float($v) ? str_replace('.', ',', (string) round($v, 1)) : $v))
            ->implode(', ');
    };
@endphp

<div class="container-laporan mb-5">
    <div class="header">
        <div>
            <h4 class="fw-bold mb-0" style="color: #1e293b;">Detail Prediksi
                <span class="item-sub">{{ $prediksi->item->kode_barang ?? '-' }} - {{ $prediksi->item->nama_barang ?? '-' }}</span>
            </h4>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('prediksi.index') }}" class="btn btn-outline-dark fw-bold px-3">← Kembali</a>
            @if($totalBulat > 0)
                <a href="{{ route('purchase-order.create', ['prediksi_id' => $prediksi->id]) }}" class="btn btn-success fw-bold px-3 shadow-sm">
                    <i class="bi bi-cart-plus me-1"></i> Buat Purchase Order
                </a>
            @endif
            <a href="{{ route('prediksi.pdf', $prediksi->id) }}" class="btn btn-orange fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Info umum run --}}
    <div class="pc-card">
        <div class="info-grid">
            <div class="col-full">
                <div class="label">Item</div>
                <div class="value">{{ $prediksi->item->kode_barang }} - {{ $prediksi->item->nama_barang }}</div>
            </div>
            <div class="col-full">
                <div class="label">Periode Data Historis</div>
                <div class="value">{{ \Carbon\Carbon::parse($prediksi->data_start)->format('d M Y') }} - {{ \Carbon\Carbon::parse($prediksi->data_end)->format('d M Y') }}</div>
            </div>
            <div>
                <div class="label">Frekuensi</div>
                <div class="value">{{ ucfirst($prediksi->frequency) }}</div>
            </div>
            <div>
                <div class="label">Horizon Prediksi</div>
                <div class="value">{{ $prediksi->horizon }} hari</div>
            </div>
            <div>
                <div class="label">Model Terpilih</div>
                <div class="value"><span class="badge-model {{ $badgeFor($prediksi->selected_model) }}">{{ $prediksi->selected_model }}</span></div>
            </div>
            <div>
                <div class="label">Metrik Seleksi</div>
                <div class="value">{{ $prediksi->selection_metric }}</div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Hasil Prediksi --}}
    <div class="summary-card">
        <div class="summary-heading">Ringkasan Hasil Prediksi</div>
        <div class="summary-title">
            Perkiraan kebutuhan <strong>{{ $prediksi->item->nama_barang }}</strong> untuk
            {{ $prediksi->horizon }} hari ke depan
        </div>
        <div class="summary-stats">
            <div class="summary-stat summary-stat-highlight">
                <div class="summary-number">{{ number_format($totalBulat, 0, ',', '.') }}</div>
                <div class="summary-unit">Total kebutuhan ({{ $satuan }})</div>
            </div>
            <div class="summary-stat">
                <div class="summary-number">{{ number_format($rataRata, 2, ',', '.') }}</div>
                <div class="summary-unit">Rata-rata per hari</div>
            </div>
            <div class="summary-stat">
                <div class="summary-number">{{ $prediksi->horizon }} hari</div>
                <div class="summary-unit">
                    @if($tanggalMulai && $tanggalSelesai)
                        {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M') }} - {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}
                    @else
                        Periode prediksi
                    @endif
                </div>
            </div>
        </div>
        <div class="summary-note">
            Angka ini adalah perkiraan sistem berdasarkan pola historis barang keluar, dihitung
            pakai model <strong>{{ $prediksi->selected_model }}</strong>. Gunakan angka "Total kebutuhan"
            sebagai patokan awal untuk menyiapkan stok. Untuk melihat seberapa dekat prediksi ini
            dengan kenyataan, cek kolom <strong>Actual</strong> dan <strong>Selisih</strong> di bagian
            "Rincian Hasil Prediksi" di bawah, setelah tanggalnya lewat.
        </div>
    </div>

    {{-- Kurva actual vs forecast --}}
    <div class="section-title">
        Kurva Actual vs Prediksi
        <button type="button" class="info-btn" data-bs-toggle="modal" data-bs-target="#chartInfoModal" aria-label="Info warna kurva">i</button>
    </div>
    <div class="chart-card">
        <div class="chart-box"><canvas id="forecastChart"></canvas></div>
    </div>

    {{--
        Tingkat akurasi berdasarkan MAPE (skala Lewis, 1982).
        MAPE hanya untuk label interpretasi; pemilihan model tetap pakai RMSE.
    --}}
    @php
        $mapeValue = $selectedResult->mase_atau_wape ?? null;
        $akurasiLabel = null; $akurasiClass = null; $akurasiDesc = null; $akurasiIcon = null;

        if ($mapeValue !== null) {
            if ($mapeValue < 10) {
                $akurasiLabel = 'Sangat Akurat'; $akurasiClass = 'akurasi-sangat-akurat'; $akurasiIcon = '🟢';
                $akurasiDesc = 'Prediksi ini sangat bisa diandalkan rata-rata melesetnya kecil sekali.';
            } elseif ($mapeValue < 20) {
                $akurasiLabel = 'Akurat'; $akurasiClass = 'akurasi-akurat'; $akurasiIcon = '🔵';
                $akurasiDesc = 'Prediksi ini cukup bisa diandalkan untuk dijadikan acuan stok.';
            } elseif ($mapeValue < 50) {
                $akurasiLabel = 'Cukup Akurat'; $akurasiClass = 'akurasi-cukup-akurat'; $akurasiIcon = '🟡';
                $akurasiDesc = 'Prediksi ini masih wajar dipakai, tapi sebaiknya tetap dicek ulang berkala.';
            } else {
                $akurasiLabel = 'Tidak Akurat'; $akurasiClass = 'akurasi-tidak-akurat'; $akurasiIcon = '🔴';
                $akurasiDesc = 'Prediksi ini kurang bisa diandalkan, jangan dijadikan satu-satunya acuan.';
            }
        }
    @endphp

    @if($akurasiLabel)
        <div class="accuracy-badge {{ $akurasiClass }}">
            <div class="accuracy-icon">{{ $akurasiIcon }}</div>
            <div class="accuracy-text">
                <div class="accuracy-label">
                    Tingkat Akurasi: {{ $akurasiLabel }}
                    <button type="button" class="info-btn" data-bs-toggle="modal" data-bs-target="#accuracyModal" aria-label="Info tingkat akurasi">i</button>
                </div>
                <div class="accuracy-desc">{{ $akurasiDesc }}</div>
            </div>
            <div class="accuracy-mape">MAPE {{ number_format($mapeValue, 1, ',', '.') }}%</div>
        </div>
    @endif

    {{-- Rincian Hasil Prediksi --}}
    <div class="section-title">
        Rincian Hasil Prediksi ({{ $prediksi->selected_model }})
        <button type="button" class="info-btn" data-bs-toggle="modal" data-bs-target="#kolomInfoModal" aria-label="Info kolom tabel">i</button>
    </div>


    {{-- DESKTOP: tabel --}}
    <div class="table-wrapper scroll-y d-none d-md-block">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Prediksi Kebutuhan</th>
                    <th>Actual</th>
                    <th>Selisih</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($forecastValues as $fv)
                    @php $selisih = $fv->actual_quantity_out !== null ? round($fv->actual_quantity_out) - round($fv->predicted_requirement) : null; @endphp
                    <tr>
                        <td class="text-left fw-bold" style="color:#1e293b;">
                            {{ \Carbon\Carbon::parse($fv->forecast_date)->format('d M Y') }}
                            <span class="rincian-step">t+{{ $fv->horizon_step }}</span>
                        </td>
                        <td><span class="rincian-pred-badge">{{ number_format($fv->predicted_requirement, 0, ',', '.') }}</span></td>
                        <td>
                            @if($fv->actual_quantity_out !== null)
                                <span class="rincian-actual-badge rincian-actual-done">{{ number_format($fv->actual_quantity_out, 0, ',', '.') }}</span>
                            @else
                                <span class="rincian-actual-badge rincian-actual-pending">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if($selisih !== null)
                                <span class="rincian-selisih-badge {{ $selisih >= 0 ? 'rincian-selisih-plus' : 'rincian-selisih-minus' }}">
                                    {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="rincian-actual-badge rincian-actual-pending">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- HP: kartu --}}
    <div class="rc-list d-md-none">
        @foreach ($forecastValues as $fv)
            @php $selisih = $fv->actual_quantity_out !== null ? round($fv->actual_quantity_out) - round($fv->predicted_requirement) : null; @endphp
            <div class="rc-card">
                <div>
                    <div class="rc-title">
                        {{ \Carbon\Carbon::parse($fv->forecast_date)->format('d M Y') }}
                        <span class="rincian-step">t+{{ $fv->horizon_step }}</span>
                    </div>
                    <div class="rc-sub">
                        Actual:
                        @if($fv->actual_quantity_out !== null)
                            <span class="rincian-actual-badge rincian-actual-done">{{ number_format($fv->actual_quantity_out, 0, ',', '.') }}</span>
                        @else
                            <span class="rincian-actual-badge rincian-actual-pending">Menunggu</span>
                        @endif
                    </div>
                </div>
                <div class="text-end">
                    <div class="rc-sub mt-0 mb-1">Prediksi</div>
                    <span class="rincian-pred-badge">{{ number_format($fv->predicted_requirement, 0, ',', '.') }}</span>
                    @if($selisih !== null)
                        <div class="mt-1">
                            <span class="rincian-selisih-badge {{ $selisih >= 0 ? 'rincian-selisih-plus' : 'rincian-selisih-minus' }}">
                                {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih, 0, ',', '.') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Seberapa Akurat Prediksi Ini? (disembunyikan by default) --}}
    @if($selectedResult)
        <details class="section-accordion">
            <summary>
                <span class="stitle">Seberapa Akurat Prediksi Ini?</span>
            </summary>
            <div class="section-accordion-body">
                <div class="metric-cards">
                    <div class="metric-card">
                        <div class="metric-label">RMSE</div>
                        <div class="metric-value">{{ number_format($selectedResult->rmse, 2, ',', '.') }}</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-label">MAPE</div>
                        <div class="metric-value">{{ number_format($selectedResult->mase_atau_wape, 2, ',', '.') }}%</div>
                    </div>
                    @if($selectedResult->aic_aicc !== null)
                        <div class="metric-card">
                            <div class="metric-label">AIC</div>
                            <div class="metric-value">{{ number_format($selectedResult->aic_aicc, 2, ',', '.') }}</div>
                        </div>
                    @endif
                </div>

                <details class="small-toggle">
                    <summary>Apa arti dari angka ini? (klik untuk lebih lanjut) </summary>
                    <div class="accordion-body">
                        <div class="explain-item">
                            <div class="explain-title">🎯 RMSE {{ number_format($selectedResult->rmse, 2, ',', '.') }}</div>
                            <div class="explain-desc">
                                Ini kira-kira seberapa besar "rata-rata melesetnya" prediksi dibanding kejadian
                                sebenarnya, dalam satuan barang yang sama. Kalau RMSE-nya
                                <strong>{{ number_format($selectedResult->rmse, 2, ',', '.') }}</strong>, artinya prediksi
                                biasanya meleset sekitar segitu {{ $satuan }} dari angka aslinya. Semakin kecil angkanya,
                                semakin akurat prediksinya. RMSE ini juga yang dipakai sistem untuk memilih model
                                terbaik, karena RMSE lebih "peka" terhadap lonjakan tak terduga dibanding metrik lain.
                            </div>
                        </div>
                
                        <div class="explain-item">
                            <div class="explain-title">📊 MAPE {{ number_format($selectedResult->mase_atau_wape, 2, ',', '.') }}%</div>
                            <div class="explain-desc">
                                Ini versi persentase-nya, biar lebih gampang dibayangkan: rata-rata, prediksi
                                sistem ini meleset sekitar
                                <strong>{{ number_format($selectedResult->mase_atau_wape, 1, ',', '.') }}%</strong>
                                dari angka aslinya di tiap hari. Angka MAPE inilah yang dipetakan jadi label
                                "Tingkat Akurasi" di atas, mengikuti skala Lewis (1982): di bawah 10% = Sangat
                                Akurat, 10-20% = Akurat, 20-50% = Cukup Akurat, di atas 50% = Tidak Akurat.
                            </div>
                        </div>
                        @if($selectedResult->aic_aicc !== null)
                        <div class="explain-item">
                            <div class="explain-title">⚙️ AIC {{ number_format($selectedResult->aic_aicc, 2, ',', '.') }}</div>
                            <div class="explain-desc">
                                Angka ini khusus dipakai untuk model ARIMA, untuk membandingkan seberapa "pas"
                                model ini dengan data tanpa dibuat terlalu rumit. Angka ini tidak punya satuan
                                khusus dan hanya berguna kalau dibandingkan dengan AIC dari model ARIMA lain
                                dengan pengaturan berbeda semakin kecil, semakin baik.
                            </div>
                        </div>
                        @endif
                        <div class="note-box" style="margin-top: 14px; margin-bottom: 0;">
                            Tidak ada prediksi yang 100% tepat. Angka-angka di atas ada sebagai perkiraan
                            seberapa "bisa dipercaya" hasil prediksi ini sebelum dipakai untuk keputusan
                            stok.
                        </div>
                    </div>
                </details>
            </div>
        </details>
    @endif

    {{-- Perbandingan Semua Model yang Diuji (disembunyikan by default) --}}
    <details class="section-accordion">
        <summary>
            <span class="stitle">Perbandingan Semua Model yang Diuji</span>
      
        </summary>
        <div class="section-accordion-body">
            <div class="note-box">
                Sebelum menentukan model <strong>{{ $prediksi->selected_model }}</strong> sebagai yang
                dipakai, sistem mencoba 3 model peramalan berbeda dan membandingkan tingkat kesalahannya.
                Model dengan RMSE paling kecil biasanya jadi rekomendasi, tapi kamu tetap bisa pilih
                model lain kalau mau membandingkan sendiri.
            </div>

            {{-- DESKTOP: tabel --}}
            <div class="table-wrapper d-none d-md-block mb-4">
                <table>
                    <thead>
                        <tr>
                            <th>Model</th><th>Parameter</th><th>RMSE</th><th>MAPE</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prediksi->modelResults as $mr)
                            <tr class="{{ $mr->is_selected ? 'row-selected' : '' }}">
                                <td>
                                    <span class="badge-model {{ $badgeFor($mr->model_name) }}">{{ $mr->model_name }}</span>
                                    @if($mr->is_selected) <strong class="ms-1"></strong> @endif
                                </td>
                                <td><small>{{ $formatParams($mr->model_parameters) }}</small></td>
                                <td>{{ number_format($mr->rmse, 2, ',', '.') }}</td>
                                <td>{{ number_format($mr->mase_atau_wape, 2, ',', '.') }}%</td>
                                <td>{{ $mr->diagnostic_status ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- HP: kartu --}}
            <div class="rc-list d-md-none mb-4">
                @foreach ($prediksi->modelResults as $mr)
                    <div class="rc-card {{ $mr->is_selected ? 'selected' : '' }}" style="display:block;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge-model {{ $badgeFor($mr->model_name) }}">{{ $mr->model_name }}</span>
                            @if($mr->is_selected)<strong style="font-size:12px; color:#ea580c;"></strong>@endif
                        </div>
                        <div class="rc-sub">{{ $formatParams($mr->model_parameters) }}</div>
                        <div class="rc-metrics">
                            <div>RMSE: <b>{{ number_format($mr->rmse, 2, ',', '.') }}</b></div>
                            <div>MAPE: <b>{{ number_format($mr->mase_atau_wape, 2, ',', '.') }}%</b></div>
                            <div style="grid-column: 1 / -1;">Status: <b>{{ $mr->diagnostic_status ?? '-' }}</b></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pc-card">
                <div class="explain-item">
                    <div class="explain-title">🟢 SES (Simple Exponential Smoothing)</div>
                    <div class="explain-desc">
                        Model paling sederhana, nebak masa depan dengan mengambil rata-rata tertimbang dari
                        data-data terbaru (data yang lebih baru dikasih bobot lebih besar). Cocok kalau pola
                        keluar-masuk barangnya cenderung stabil, nggak naik-turun drastis dan nggak ada musim
                        tertentu. Parameter <strong>alpha</strong> menentukan seberapa besar pengaruh data
                        terbaru alpha tinggi berarti model lebih "reaktif" terhadap perubahan terakhir.
                    </div>
                </div>
                <div class="explain-item">
                    <div class="explain-title">🟣 HWES (Holt-Winters)</div>
                    <div class="explain-desc">
                        Lebih canggih dari SES model ini juga memperhitungkan <strong>tren</strong> (naik/turun
                        perlahan) dan <strong>pola musiman</strong> (misal ramai tiap akhir pekan). Cocok kalau
                        barangnya punya pola berulang mingguan. Parameter <strong>alpha, beta, gamma</strong>
                        masing-masing mengatur seberapa cepat model menyesuaikan level, tren, dan pola musiman.
                    </div>
                </div>
                <div class="explain-item">
                    <div class="explain-title">🟠 ARIMA</div>
                    <div class="explain-desc">
                        Model statistik yang mempelajari hubungan antara nilai hari ini dengan nilai beberapa
                        hari sebelumnya. Parameter <strong>p</strong> menentukan berapa hari ke belakang yang
                        dijadikan acuan, dan <strong>d</strong> menentukan berapa kali data "diratakan" dulu
                        (differencing) supaya polanya lebih mudah dibaca sistem. Cocok untuk pola yang lebih
                        kompleks dan nggak terlalu musiman.
                    </div>
                </div>
                <div class="explain-item">
                    <div class="explain-title">Kenapa parameternya bisa beda-beda tiap prediksi?</div>
                    <div class="explain-desc">
                        Sistem otomatis mencoba banyak kombinasi parameter untuk tiap model (proses ini disebut
                        <em>grid search</em>), lalu memilih kombinasi yang menghasilkan RMSE paling kecil pada
                        data historis item ini. Jadi parameter yang muncul di kolom "Parameter" di atas bukan
                        angka tetap itu adalah hasil pencarian otomatis yang paling cocok khusus untuk pola keluar
                        masuk item <strong>{{ $prediksi->item->nama_barang }}</strong>.
                    </div>
                </div>
            </div>
        </div>
    </details>
</div>

{{-- ================= MODAL ================= --}}
{{-- Arti warna kurva --}}
<div class="modal fade" id="chartInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Arti Warna di Kurva Ini</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p>Kurva ini membandingkan data historis dengan hasil prediksi sistem. Berikut arti tiap warnanya:</p>
                <table>
                    <tbody>
                        <tr>
                            <td style="width: 28px;"><span style="display:inline-block;width:14px;height:14px;border-radius:3px;background:#1e293b;"></span></td>
                            <td><strong>Actual (Historis)</strong> — data barang keluar yang sudah benar-benar terjadi, dipakai sebagai dasar perhitungan model.</td>
                        </tr>
                        <tr>
                            <td><span style="display:inline-block;width:14px;height:14px;border-radius:3px;background:#f97316;"></span></td>
                            <td><strong>Prediksi</strong> — garis putus-putus, perkiraan sistem untuk hari-hari ke depan.</td>
                        </tr>
                        <tr>
                            <td><span style="display:inline-block;width:14px;height:14px;border-radius:3px;background:#10b981;"></span></td>
                            <td><strong>Actual (Realisasi)</strong> — kalau tanggal prediksinya sudah lewat dan datanya sudah tercatat, garis ini muncul menunjukkan angka sebenarnya, biar kelihatan seberapa dekat prediksi sama kenyataan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Penjelasan kolom tabel rincian --}}
<div class="modal fade" id="kolomInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Penjelasan Kolom Rincian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="explain-item">
                    <div class="explain-title">Tanggal</div>
                    <div class="explain-desc">
                        Hari yang diprediksi sistem, dihitung mulai dari sehari setelah data historis terakhir yang
                        dipakai. Label <strong>t+1, t+2, dst</strong> menunjukkan urutan hari ke berapa dari data
                        terakhir misalnya t+1 berarti prediksi untuk 1 hari setelah tanggal terakhir data historis.
                    </div>
                </div>
                <div class="explain-item">
                    <div class="explain-title">Prediksi Kebutuhan</div>
                    <div class="explain-desc">
                        Angka hasil model peramalan terpilih (<strong>{{ $prediksi->selected_model }}</strong>)
                        berdasarkan pola historis barang keluar item ini. Model mempelajari tren dan (kalau ada)
                        pola musiman dari data sebelumnya, lalu memproyeksikan kebutuhan tiap tanggal ke depan.
                    </div>
                </div>
                <div class="explain-item">
                    <div class="explain-title">Actual</div>
                    <div class="explain-desc">
                        Diambil dari data transaksi barang keluar yang sesungguhnya terjadi pada tanggal tersebut.
                        Tertulis "Menunggu" selama tanggalnya belum lewat atau datanya belum tercatat. Begitu ada
                        transaksi barang keluar pada tanggal itu, angkanya otomatis muncul di sini.
                    </div>
                </div>
                <div class="explain-item">
                    <div class="explain-title">Selisih</div>
                    <div class="explain-desc">
                        Dihitung dengan rumus <strong>Actual − Prediksi Kebutuhan</strong>. Positif (hijau) artinya
                        barang keluar sebenarnya lebih banyak dari perkiraan, negatif (merah) artinya lebih sedikit.
                        Kolom ini membantu melihat akurasi per hari, sebagai pelengkap RMSE/MAPE yang menghitung
                        rata-rata error untuk seluruh periode prediksi.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($akurasiLabel)
    {{-- Penjelasan kategori akurasi --}}
    <div class="modal fade" id="accuracyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kenapa masuk kategori "{{ $akurasiLabel }}"?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Nilai <strong>MAPE (Mean Absolute Percentage Error)</strong> hasil prediksi ini adalah
                        <strong>{{ number_format($mapeValue, 2, ',', '.') }}%</strong> — artinya rata-rata prediksi
                        meleset sekitar segitu persen dari angka aslinya. Angka ini dipetakan ke salah satu
                        dari 4 kategori berikut, mengikuti skala interpretasi MAPE dari Lewis (1982):
                    </p>
                    <table>
                        <thead>
                            <tr><th>Rentang MAPE</th><th>Kategori</th></tr>
                        </thead>
                        <tbody>
                            <tr class="{{ $akurasiLabel === 'Sangat Akurat' ? 'row-highlight' : '' }}"><td>&lt; 10%</td><td>🟢 Sangat Akurat</td></tr>
                            <tr class="{{ $akurasiLabel === 'Akurat' ? 'row-highlight' : '' }}"><td>10% – 20%</td><td>🔵 Akurat</td></tr>
                            <tr class="{{ $akurasiLabel === 'Cukup Akurat' ? 'row-highlight' : '' }}"><td>20% – 50%</td><td>🟡 Cukup Akurat</td></tr>
                            <tr class="{{ $akurasiLabel === 'Tidak Akurat' ? 'row-highlight' : '' }}"><td>&gt; 50%</td><td>🔴 Tidak Akurat</td></tr>
                        </tbody>
                    </table>
                    <p class="mb-0">
                        Karena MAPE prediksi ini <strong>{{ number_format($mapeValue, 2, ',', '.') }}%</strong> berada
                        di rentang tersebut, hasilnya dikategorikan sebagai
                        <strong>"{{ $akurasiLabel }}"</strong>. Kategori ini hanya untuk memudahkan membaca
                        hasil model tetap dipilih berdasarkan RMSE terkecil, bukan berdasarkan kategori ini.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Format angka Indonesia (koma untuk desimal, titik untuk ribuan)
    const fmtID = (v, min = 0) => Number(v).toLocaleString('id-ID', { minimumFractionDigits: min, maximumFractionDigits: min });

    // Semua angka di grafik dibulatkan (tanpa koma)
    const roundArr = arr => arr.map(v => (v === null || v === undefined) ? null : Math.round(v));

    const historicalLabels = {!! json_encode($historicalSeries->pluck('tanggal')->values()) !!};
    const historicalData   = roundArr({!! json_encode($historicalSeries->pluck('y')->values()) !!});

    const forecastLabels = {!! json_encode($forecastValues->pluck('forecast_date')->values()) !!};
    const forecastData   = roundArr({!! json_encode($forecastValues->pluck('predicted_requirement')->values()) !!});
    const actualForecastData = roundArr({!! json_encode($forecastValues->pluck('actual_quantity_out')->values()) !!});

    const allLabels = [...historicalLabels, ...forecastLabels];

    // Ada data actual yang sudah terisi di periode forecast (tanggal yang sudah lewat)?
    const hasActualForecastData = actualForecastData.some(v => v !== null && v !== undefined);

    // Padding null di area historis supaya garis forecast mulai pas di ujung actual
    const lastHist = historicalData[historicalData.length - 1];
    const paddedForecast = [...Array(historicalLabels.length - 1).fill(null), lastHist, ...forecastData];
    const paddedActualForecast = [...Array(historicalLabels.length - 1).fill(null), lastHist, ...actualForecastData];

    const chartDatasets = [
        {
            label: 'Actual (Historis)',
            data: [...historicalData, ...Array(forecastLabels.length).fill(null)],
            borderColor: '#1e293b',
            backgroundColor: 'transparent',
            borderWidth: 2,
            pointRadius: 0,
            tension: 0.2,
        },
        {
            label: 'Prediksi',
            data: paddedForecast,
            borderColor: '#f97316',
            borderDash: [6, 4],
            backgroundColor: 'transparent',
            borderWidth: 2,
            pointRadius: 2,
            tension: 0.2,
        },
    ];

    if (hasActualForecastData) {
        chartDatasets.push({
            label: 'Actual (Realisasi)',
            data: paddedActualForecast,
            borderColor: '#10b981',
            backgroundColor: 'transparent',
            borderWidth: 2,
            pointRadius: 3,
            pointBackgroundColor: '#10b981',
            tension: 0.2,
        });
    }

    new Chart(document.getElementById('forecastChart').getContext('2d'), {
        type: 'line',
        data: { labels: allLabels, datasets: chartDatasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { labels: { boxWidth: 14, usePointStyle: true } },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: ${fmtID(ctx.parsed.y)}`
                    }
                }
            },
            scales: {
                // Sumbu Y hanya bilangan bulat, format Indonesia
                y: { beginAtZero: true, ticks: { precision: 0, callback: v => fmtID(v) } },
                x: { ticks: { maxTicksLimit: 8, maxRotation: 0, autoSkip: true } }
            }
        }
    });
</script>
@endsection