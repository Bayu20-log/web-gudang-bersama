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

    .pc-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 20px 24px; margin-bottom: 22px; }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px; }
    .info-grid .label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; color: #94a3b8; margin-bottom: 3px; font-weight: 600; }
    .info-grid .value { font-size: 15px; font-weight: 600; color: #1e293b; }

    .badge-status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    .badge-pending { background: #fff7ed; color: #c2410c; }
    .badge-done { background: #ecfdf5; color: #047857; }

    .summary-card {
        background: #1e293b; border-bottom: 4px solid #f97316; border-radius: 12px;
        padding: 24px 26px; margin-bottom: 24px; color: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.12); position: relative; overflow: hidden;
    }
    .summary-card::before { content: ''; position: absolute; top: -40px; right: -40px; width: 150px; height: 150px; background: rgba(249,115,22,0.12); border-radius: 50%; }
    .summary-heading { font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.8; margin-bottom: 4px; font-weight: 600; position: relative; }
    .summary-title { font-size: 15px; margin-bottom: 18px; position: relative; }
    .summary-stats { display: flex; flex-wrap: wrap; gap: 12px; position: relative; z-index: 1; }
    .summary-stat { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 10px; padding: 14px 18px; flex: 1 1 150px; }
    .summary-stat .summary-number { font-size: 26px; font-weight: 800; line-height: 1.1; }
    .summary-stat .summary-unit { font-size: 12px; opacity: 0.85; margin-top: 3px; }
    .summary-stat-highlight { background: #f97316; border-color: #fdba74; box-shadow: 0 4px 14px rgba(249,115,22,0.35); }
    .summary-stat-highlight .summary-unit { opacity: 1; font-weight: 700; }

    .section-title { font-size: 17px; font-weight: 700; margin: 30px 0 14px; color: #1e293b; display: flex; align-items: center; gap: 8px; }
    .section-title::before { content: ''; width: 4px; height: 18px; background: #f97316; border-radius: 4px; display: inline-block; }

    .table-wrapper { width: 100%; overflow-x: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; }
    .table-wrapper table { width: 100%; border-collapse: collapse; }
    .table-wrapper th, .table-wrapper td { padding: 14px 18px; text-align: center; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-size: 14px; }
    .table-wrapper th { background-color: #1e293b !important; color: #fff !important; font-weight: 600; white-space: nowrap; border-bottom: 4px solid #f97316; letter-spacing: 0.5px; }
    .table-wrapper td.text-left { text-align: left; }

    .rc-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 14px 16px; border-left: 4px solid #f97316; }
    .rc-title { font-weight: 700; color: #1e293b; font-size: 14px; }
    .rc-metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 4px 14px; margin-top: 8px; font-size: 12px; color: #4b5563; }
    .rc-metrics b { color: #1e293b; }

    .note-box { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 10px; padding: 13px 15px; font-size: 13px; color: #9a3412; line-height: 1.6; }

    @media (max-width: 767.98px) {
        .container-laporan { padding: 15px 10px; }
        .header .btn { flex: 1; }
        .pc-card { padding: 16px; }
        .info-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .info-grid .col-full { grid-column: 1 / -1; }
        .summary-card { padding: 20px 18px; }
        .summary-stat { flex: 1 1 100%; }
        .summary-stat .summary-number { font-size: 24px; }
    }
</style>

@php
    $rp = fn($v) => 'Rp ' . number_format($v, 0, ',', '.');
    $realisasiUrl = route('purchase-order.realisasi', $po->id);
@endphp

<div class="container-laporan mb-5">
    <div class="header">
        <div>
            <h4 class="fw-bold mb-0" style="color: #1e293b;">Detail Purchase Order
                <span class="item-sub">{{ $po->kode_po }} &middot; {{ $po->item->nama_barang ?? '-' }}</span>
            </h4>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('purchase-order.index') }}" class="btn btn-outline-dark fw-bold px-3">← Kembali</a>
            @unless ($po->sudah_realisasi)
                <a href="{{ $realisasiUrl }}" class="btn btn-success fw-bold px-3 shadow-sm">
                    <i class="bi bi-box-arrow-in-down me-1"></i> Realisasikan ke Barang Masuk
                </a>
            @endunless
            <a href="{{ route('purchase-order.pdf', $po->id) }}" class="btn btn-orange fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    {{-- Info umum PO --}}
    <div class="pc-card">
        <div class="info-grid">
            <div class="col-full">
                <div class="label">Item</div>
                <div class="value">{{ $po->item->kode_barang ?? '-' }} - {{ $po->item->nama_barang ?? '-' }}</div>
            </div>
            <div class="col-full">
                <div class="label">Pemasok</div>
                <div class="value">{{ $po->pemasok }}</div>
            </div>
            <div>
                <div class="label">Kode PO</div>
                <div class="value">{{ $po->kode_po }}</div>
            </div>
            <div>
                <div class="label">Tanggal Pemesanan</div>
                <div class="value">{{ $po->tanggal_pemesanan->format('d M Y') }}</div>
            </div>
            <div>
                <div class="label">Status</div>
                <div class="value">
                    @if ($po->sudah_realisasi)
                        <span class="badge-status badge-done">PO Selesai</span>
                    @else
                        <span class="badge-status badge-pending">Menunggu barang sampai</span>
                    @endif
                </div>
            </div>
            @if ($po->sudah_realisasi && $po->direalisasi_at)
                <div>
                    <div class="label">Tanggal Masuk BM</div>
                    <div class="value">{{ $po->direalisasi_at->format('d M Y') }}</div>
                </div>
            @endif
            @if ($po->prediksi_id)
                <div>
                    <div class="label">Asal Prediksi</div>
                    <div class="value"><a href="{{ route('prediksi.show', $po->prediksi_id) }}" style="color:#f97316; text-decoration:none;">Prediksi #{{ $po->prediksi_id }}</a></div>
                </div>
            @endif
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="summary-card">
        <div class="summary-heading">Ringkasan Pesanan</div>
        <div class="summary-title">Pemesanan <strong>{{ $po->item->nama_barang ?? '-' }}</strong> ke <strong>{{ $po->pemasok }}</strong></div>
        <div class="summary-stats">
            <div class="summary-stat summary-stat-highlight">
                <div class="summary-number">{{ $rp($po->total_harga) }}</div>
                <div class="summary-unit">Harga pesanan</div>
            </div>
            <div class="summary-stat">
                <div class="summary-number">{{ number_format($po->jumlah, 0, ',', '.') }}</div>
                <div class="summary-unit">Jumlah ({{ $po->satuan }})</div>
            </div>
            <div class="summary-stat">
                <div class="summary-number">{{ $rp($po->harga_beli) }}</div>
                <div class="summary-unit">Harga beli per {{ $po->satuan }}</div>
            </div>
        </div>
    </div>

    {{-- Rincian item --}}
    <div class="section-title">Rincian Pesanan</div>

    <div class="table-wrapper d-none d-md-block">
        <table>
            <thead>
                <tr><th>Item</th><th>Jumlah</th><th>Satuan</th><th>Harga Beli</th><th>Total Harga</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-left fw-bold" style="color:#1e293b;">{{ $po->item->kode_barang ?? '-' }} - {{ $po->item->nama_barang ?? '-' }}</td>
                    <td>{{ number_format($po->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $po->satuan }}</td>
                    <td>{{ $rp($po->harga_beli) }}</td>
                    <td class="fw-bold" style="color:#ea580c;">{{ $rp($po->total_harga) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-md-none">
        <div class="rc-card">
            <div class="rc-title">{{ $po->item->nama_barang ?? '-' }}</div>
            <div class="rc-metrics">
                <div>Jumlah: <b>{{ number_format($po->jumlah, 0, ',', '.') }} {{ $po->satuan }}</b></div>
                <div>Harga beli: <b>{{ $rp($po->harga_beli) }}</b></div>
                <div style="grid-column: 1 / -1;">Total: <b style="color:#ea580c;">{{ $rp($po->total_harga) }}</b></div>
            </div>
        </div>
    </div>

    {{-- Catatan --}}
    <div class="section-title">Catatan</div>
    <div class="note-box">{{ $po->catatan ?: 'Tidak ada catatan.' }}</div>
</div>
@endsection
        