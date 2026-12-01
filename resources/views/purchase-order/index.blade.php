@extends('layouts.app')
@section('content')
<style>
    body { padding-top: 40px; }
    .btn-orange { background-color: #f97316; color: #fff; border: none; transition: 0.3s; }
    .btn-orange:hover { background-color: #ea580c; color: #fff; }
    .btn-outline-dark { border: 1px solid #1e293b; color: #1e293b; transition: 0.3s; background: transparent; }
    .btn-outline-dark:hover { background-color: #1e293b; color: #fff; }
    .container-laporan { max-width: 1200px; margin: auto; padding: 30px 20px; font-family: 'Segoe UI', sans-serif; }
    .header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }

    .table-wrapper { width: 100%; overflow-x: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 16px 20px; text-align: center; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    th { background-color: #1e293b !important; color: #ffffff !important; font-weight: 600; white-space: nowrap; border-bottom: 4px solid #f97316; letter-spacing: 0.5px; }
    tr:hover { background-color: #f8fafc; }
    td.text-left { text-align: left; }

    .btn-action {
        width: 36px; height: 36px; border-radius: 8px; font-size: 14px; cursor: pointer;
        text-decoration: none; display: inline-flex; align-items: center; justify-content: center;
        border: none; transition: 0.2s;
    }
    .btn-action:hover { opacity: 0.85; transform: translateY(-2px); }

    .kode-item { font-family: 'Courier New', monospace; font-size: 13px; color: #6b7280; background: #f3f4f6; padding: 2px 8px; border-radius: 6px; }
    .jumlah-po { font-weight: 700; font-size: 15px; color: #f97316; }

    /* Tombol realisasi & status */
    .btn-realisasi { height: 36px; padding: 0 14px; border-radius: 8px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; white-space: nowrap; }
    .badge-done { display: inline-flex; flex-direction: column; align-items: center; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 5px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; line-height: 1.3; }
    .badge-done small { font-weight: 500; font-size: 11px; color: #059669; }

    /* Search bar */
    .search-filter-bar { display: flex; gap: 10px; align-items: center; margin-bottom: 18px; }
    .search-bar-form {
        flex: 1; display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid #e2e8f0;
        border-radius: 10px; padding: 0 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .search-bar-form:focus-within { border-color: #f97316; box-shadow: 0 0 0 0.2rem rgba(249,115,22,0.15); }
    .search-bar-form svg { color: #94a3b8; flex-shrink: 0; }
    .search-bar-form input[type="text"] { flex: 1; border: none; outline: none; background: transparent; padding: 11px 6px; font-size: 14px; color: #1f2937; min-width: 0; }
    .search-bar-form select { border: none; outline: none; background: transparent; font-size: 13px; font-weight: 600; color: #475569; padding: 8px 4px; border-left: 1px solid #f1f5f9; }

    /* Kartu HP */
    .mobile-card-list { display: none; flex-direction: column; gap: 10px; }
    .mobile-card-item {
        background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 14px 16px; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;
        border-left: 4px solid #f97316;
    }
    .mc-title { font-weight: 700; color: #1e293b; font-size: 15px; }
    .mc-sub { font-size: 12px; color: #6b7280; margin-top: 5px; }
    .btn-action-menu { width: 34px; height: 34px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #475569; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
    .btn-action-menu:hover { border-color: #f97316; color: #f97316; }
    .action-dropdown-menu { border: none; border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); padding: 6px; min-width: 200px; }
    .action-dropdown-menu .dropdown-item { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; border-radius: 8px; padding: 9px 12px; }

    @media (max-width: 767.98px) {
        .container-laporan { padding: 15px 10px; }
        .header .btn { flex: 1; }
        .desktop-table-wrapper { display: none; }
        .mobile-card-list { display: flex; }
    }
</style>

@php
    // Ikon SVG yang sama dengan halaman prediksi
    $iconBox = '<path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2l-2.218-.887zm3.564 1.426L5.596 5 8 5.961 14.154 3.5l-2.404-.961zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923l6.5 2.6zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464L7.443.184z"/>';
    $iconDoc = '<path d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5z"/><path d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5L9.5 0zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>';
    $startNo = $data->firstItem() ?? 1;

    // Realisasi -> form Barang Masuk terisi otomatis (po_id dipakai untuk menandai PO sudah masuk)
    $realisasiUrl = fn($po) => route('purchase-order.realisasi', $po->id);
@endphp

<div class="container-laporan mb-5">
    <div class="header">
        <h4 class="fw-bold" style="color: #1e293b;">Purchase Order</h4>
    </div>

    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    {{-- Search + filter status --}}
    <div class="search-filter-bar">
        <form method="GET" action="{{ route('purchase-order.index') }}" class="search-bar-form">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
            <input type="text" name="q" placeholder="Cari kode PO atau nama item..." value="{{ request('q') }}" onchange="this.form.submit()">
            <select name="status" onchange="this.form.submit()" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="dipesan" {{ request('status') === 'dipesan' ? 'selected' : '' }}>Belum masuk BM</option>
                <option value="direalisasi" {{ request('status') === 'direalisasi' ? 'selected' : '' }}>Sudah masuk BM</option>
            </select>
        </form>
    </div>

    {{-- ================= DESKTOP (tabel) ================= --}}
    <div class="table-wrapper desktop-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode PO</th>
                    <th>Item</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>PDF PO</th>
                    <th>Realisasi ke Barang Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $i => $po)
                    <tr>
                        <td>{{ $startNo + $i }}</td>
                        <td><span class="kode-item">{{ $po->kode_po }}</span></td>
                        <td class="text-left fw-bold" style="color: #1e293b;">
                            {{ $po->item->nama_barang ?? '-' }}
                            <div class="text-muted fw-normal" style="font-size:12px;">{{ $po->pemasok }}</div>
                        </td>
                        <td><span class="jumlah-po">{{ number_format($po->jumlah, 0, ',', '.') }}</span></td>
                        <td>{{ $po->satuan }}</td>
                        <td>
                            <a href="{{ route('purchase-order.pdf', $po->id) }}" target="_blank" class="btn-action text-white shadow-sm" style="background-color: #10b981;" title="Unduh PDF PO">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">{!! $iconDoc !!}</svg>
                            </a>
                        </td>
                        <td>
                            @if ($po->sudah_realisasi)
                                <span class="badge-done">PO Selesai
                                    @if($po->direalisasi_at)<small>{{ $po->direalisasi_at->format('d M Y') }}</small>@endif
                                </span>
                            @else
                                <a href="{{ $realisasiUrl($po) }}" class="btn-realisasi btn-orange shadow-sm" title="Barang sudah sampai? Realisasikan ke Barang Masuk">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">{!! $iconBox !!}</svg> Realisasikan
                                </a>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('purchase-order.show', $po->id) }}" class="btn-action text-white shadow-sm" style="background-color: #3b82f6;" title="Lihat Detail PO">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted fw-medium">Belum ada purchase order.<br><small>Buat dari hasil prediksi, lalu realisasikan ke Barang Masuk saat barang sampai.</small></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ================= HP (kartu) ================= --}}
    <div class="mobile-card-list">
        @forelse ($data as $po)
            <div class="mobile-card-item">
                <div>
                    <div class="mc-title">{{ $po->item->nama_barang ?? '-' }}</div>
                    <div class="mc-sub"><span class="kode-item">{{ $po->kode_po }}</span></div>
                    <div class="mc-sub">{{ $po->pemasok }}</div>
                    <div class="mc-sub">
                        @if ($po->sudah_realisasi)
                            <span class="badge-done" style="padding:3px 10px;">Sudah masuk BM</span>
                        @else
                            <span class="text-muted">Belum masuk BM</span>
                        @endif
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-bold mb-1" style="color:#f97316;">
                        {{ number_format($po->jumlah, 0, ',', '.') }}
                        <div class="text-muted fw-normal" style="font-size:11px;">{{ $po->satuan }}</div>
                    </div>
                    <div class="dropdown">
                        <button class="btn-action-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Menu Aksi">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end action-dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('purchase-order.show', $po->id) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#3b82f6" viewBox="0 0 16 16"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg> Lihat Detail
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('purchase-order.pdf', $po->id) }}" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#10b981" viewBox="0 0 16 16">{!! $iconDoc !!}</svg> Unduh PDF PO
                                </a>
                            </li>
                            @unless ($po->sudah_realisasi)
                                <li>
                                    <a class="dropdown-item" href="{{ $realisasiUrl($po) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#f97316" viewBox="0 0 16 16">{!! $iconBox !!}</svg> Realisasikan ke Barang Masuk
                                    </a>
                                </li>
                            @endunless
                        </ul>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted fw-medium">Belum ada purchase order.</div>
        @endforelse
    </div>

    @php
        $total = $data->total();
        $first = $data->firstItem() ?? ($total ? 1 : 0);
        $last  = $data->lastItem() ?? $total;
    @endphp
    <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="small text-muted mb-2 mb-md-0 fw-medium">Menampilkan {{ $first }} - {{ $last }} dari {{ $total }} data</div>
        <div>{{ $data->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection