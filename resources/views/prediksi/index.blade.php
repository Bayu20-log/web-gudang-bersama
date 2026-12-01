@extends('layouts.app')
@section('content')
<style>
    body { padding-top: 40px; }
    .btn-orange { background-color: #f97316; color: #fff; border: none; transition: 0.3s; }
    .btn-orange:hover { background-color: #ea580c; color: #fff; }
    .btn-outline-dark { border: 1px solid #1e293b; color: #1e293b; transition: 0.3s; background: transparent; }
    .btn-outline-dark:hover { background-color: #1e293b; color: #fff; }
    .bg-dark-header { background-color: #1e293b !important; color: #fff; border-bottom: 2px solid #f97316; }
    .container-laporan { max-width: 1200px; margin: auto; padding: 30px 20px; font-family: 'Segoe UI', sans-serif; }
    .header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }

    .table-wrapper { width: 100%; overflow-x: auto; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 16px 20px; text-align: center; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    th { background-color: #1e293b !important; color: #ffffff !important; font-weight: 600; white-space: nowrap; border-bottom: 4px solid #f97316; letter-spacing: 0.5px; }
    th a { color: #ffffff; text-decoration: none; }
    th a:hover { text-decoration: underline; }
    tr:hover { background-color: #f8fafc; }
    td.text-left { text-align: left; }

    .btn-action {
        width: 36px; height: 36px; border-radius: 8px; font-size: 14px; cursor: pointer;
        text-decoration: none; display: inline-flex; align-items: center; justify-content: center;
        border: none; transition: 0.2s;
    }
    .btn-action:hover { opacity: 0.85; transform: translateY(-2px); }

    /* Khusus halaman prediksi */
    .kode-item {
        font-family: 'Courier New', monospace; font-size: 13px; color: #6b7280;
        background: #f3f4f6; padding: 2px 8px; border-radius: 6px;
    }
    .badge-model {
        padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;
        color: #fff; display: inline-block;
    }
    .badge-ses { background-color: #10b981; }
    .badge-hwes { background-color: #8b5cf6; }
    .badge-arima { background-color: #f59e0b; }

    .periode-box { font-size: 13px; line-height: 1.4; }
    .periode-box .horizon-days { font-weight: 600; color: #1e293b; }
    .periode-box .periode-range { color: #6b7280; font-size: 12px; }

    .hasil-prediksi { font-weight: 700; font-size: 15px; color: #f97316; }
    .hasil-prediksi .unit-label { font-weight: 400; font-size: 12px; color: #6b7280; display: block; }

    /* Search bar + tombol filter */
    .search-filter-bar { display: flex; gap: 10px; align-items: center; margin-bottom: 18px; }
    .search-bar-form {
        flex: 1; position: relative; display: flex; align-items: center;
        background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .search-bar-form:focus-within { border-color: #f97316; box-shadow: 0 0 0 0.2rem rgba(249,115,22,0.15); }
    .search-bar-form svg { color: #94a3b8; flex-shrink: 0; }
    .search-bar-form input[type="text"] {
        flex: 1; border: none; outline: none; background: transparent;
        padding: 11px 10px; font-size: 14px; color: #1f2937;
    }
    .filter-icon-btn {
        position: relative; width: 44px; height: 44px; border-radius: 10px; border: 1px solid #e2e8f0;
        background: #fff; color: #1e293b; display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: 0.2s; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .filter-icon-btn:hover { border-color: #f97316; color: #f97316; }
    .filter-dot { position: absolute; top: 8px; right: 8px; width: 9px; height: 9px; border-radius: 50%; background: #f97316; border: 2px solid #fff; }

    /* Panel filter (offcanvas bottom) */
    .offcanvas-filter .offcanvas-title { font-weight: 700; color: #1e293b; }
    .offcanvas-filter label { font-size: 13px; font-weight: 600; color: #4b5563; margin: 10px 0 6px; display: block; }
    .offcanvas-filter .form-control:focus { border-color: #f97316; box-shadow: 0 0 0 0.2rem rgba(249,115,22,0.15); }
    .filter-chip-group { display: flex; flex-wrap: wrap; gap: 8px; }
    .filter-chip {
        margin: 0 !important; display: inline-flex !important; align-items: center;
        padding: 7px 14px; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff;
        font-size: 13px !important; font-weight: 600; color: #475569 !important; cursor: pointer; transition: 0.15s;
    }
    .filter-chip.active { background: #f97316; border-color: #f97316; color: #fff !important; }
    .offcanvas-footer { display: flex; gap: 10px; padding: 14px 16px; border-top: 1px solid #f1f5f9; }

    /* Tabel desktop vs kartu HP: salah satu saja yang tampil */
    .mobile-card-list { display: none; flex-direction: column; gap: 10px; }
    .mobile-card-item {
        background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 14px 16px; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;
        border-left: 4px solid #f97316;
    }
    .mc-title { font-weight: 700; color: #1e293b; font-size: 15px; }
    .mc-sub { font-size: 12px; color: #6b7280; margin-top: 5px; }
    .btn-action-menu {
        width: 34px; height: 34px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff;
        color: #475569; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
    }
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
    $badgeFor = fn($model) => match($model) {
        'SES' => 'badge-ses',
        'HWES' => 'badge-hwes',
        'ARIMA' => 'badge-arima',
        default => 'badge-ses',
    };
    $sortBy = $sortBy ?? request('sort_by', 'tanggal_mulai_prediksi');
    $sortDir = $sortDir ?? request('sort_dir', 'desc');
    $startNo = $data->firstItem() ?? 1;
    $modelOptions = ['SES' => 'SES', 'HWES' => 'HWES (Holt-Winters)', 'ARIMA' => 'ARIMA'];

    // Periode prediksi diambil dari tanggal forecast yang tersimpan (bukan dari data_end),
    // supaya benar untuk mode backtest maupun kalau ada gap antara data terakhir dan tanggal mulai.
    $periodeOf = function ($run) {
        $mulai = $run->tanggal_mulai_prediksi
            ? \Carbon\Carbon::parse($run->tanggal_mulai_prediksi)
            : \Carbon\Carbon::parse($run->data_end)->addDay();
        $akhir = $mulai->copy()->addDays(max(0, $run->horizon - 1));
        return [$mulai, $akhir];
    };

    // Satuan mengikuti item yang diprediksi (cadangan "unit" kalau item/satuannya kosong)
    $satuanOf = fn($run) => ($run->item ? \App\Models\PurchaseOrder::satuanOf($run->item) : null) ?: 'unit';

    // Link "Buat PO" -> form Purchase Order terisi otomatis dari hasil prediksi
    $poUrl = fn($run) => route('purchase-order.create', ['prediksi_id' => $run->id]);

    // Ikon (SVG inline): kardus untuk "Buat Purchase Order", dokumen untuk "Unduh PDF"
    $iconBox = '<path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2l-2.218-.887zm3.564 1.426L5.596 5 8 5.961 14.154 3.5l-2.404-.961zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923l6.5 2.6zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464L7.443.184z"/>';
    $iconDoc = '<path d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5z"/><path d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5L9.5 0zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>';
@endphp

<div class="container-laporan mb-5">
    <div class="header">
        <h4 class="fw-bold" style="color: #1e293b;">Riwayat Prediksi Barang Keluar</h4>
        <a href="{{ route('prediksi.create') }}" class="btn btn-orange fw-bold px-4 py-2 shadow-sm">+ Buat Prediksi Baru</a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Search bar + tombol filter --}}
    <div class="search-filter-bar">
        <form method="GET" action="{{ route('prediksi.index') }}" class="search-bar-form">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
            <input type="text" name="nama_barang" placeholder="Cari nama barang..." value="{{ request('nama_barang') }}" onchange="this.form.submit()">
            @if(request('selected_model'))<input type="hidden" name="selected_model" value="{{ request('selected_model') }}">@endif
            @if(request('sort_by'))<input type="hidden" name="sort_by" value="{{ request('sort_by') }}">@endif
            @if(request('sort_dir'))<input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">@endif
        </form>
        <button type="button" class="filter-icon-btn" data-bs-toggle="offcanvas" data-bs-target="#filterPrediksi" title="Filter">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.5 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3ZM9.05 3a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0V3h9.05Zm-4.9 5a2.5 2.5 0 0 1 4.9 0H16v1H9.05a2.5 2.5 0 0 1-4.9 0H0V8h4.15Zm.9.5a1.5 1.5 0 1 0 3 0 1.5 1.5 0 0 0-3 0ZM.5 12a2.5 2.5 0 0 1 4.9 0H16v1H5.4a2.5 2.5 0 0 1-4.9 0H0v-1h.5Z"/></svg>
            @if(request('selected_model'))<span class="filter-dot"></span>@endif
        </button>
    </div>

    {{-- Panel filter bottom-sheet --}}
    <div class="offcanvas offcanvas-bottom offcanvas-filter" tabindex="-1" id="filterPrediksi" style="height:auto; max-height:80vh; border-radius:20px 20px 0 0;">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Filter Prediksi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <form method="GET" action="{{ route('prediksi.index') }}" class="d-flex flex-column">
            <div class="offcanvas-body">
                <label>Cari Barang</label>
                <input type="text" name="nama_barang" class="form-control" value="{{ request('nama_barang') }}" placeholder="Ketik nama barang...">
                <label>Model Forecast</label>
                <div class="filter-chip-group">
                    <label class="filter-chip {{ request('selected_model') ? '' : 'active' }}">
                        <input type="radio" name="selected_model" value="" class="d-none" {{ request('selected_model') ? '' : 'checked' }}> Semua
                    </label>
                    @foreach($modelOptions as $val => $label)
                        <label class="filter-chip {{ request('selected_model') == $val ? 'active' : '' }}">
                            <input type="radio" name="selected_model" value="{{ $val }}" class="d-none" {{ request('selected_model') == $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="offcanvas-footer">
                <a href="{{ route('prediksi.index') }}" class="btn btn-outline-dark fw-bold flex-fill">Reset</a>
                <button type="submit" class="btn btn-orange fw-bold flex-fill">Terapkan</button>
            </div>
        </form>
    </div>

    {{-- ================= TAMPILAN DESKTOP (tabel) ================= --}}
    <div class="table-wrapper desktop-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Item</th>
                    <th>Nama Item</th>
                    <th>
                        <a href="{{ route('prediksi.index', array_merge(request()->all(), ['sort_by' => 'selected_model', 'sort_dir' => ($sortBy === 'selected_model' && $sortDir === 'asc') ? 'desc' : 'asc'])) }}">
                            Model Forecast
                            @if($sortBy === 'selected_model')
                                {{ $sortDir === 'asc' ? '↑' : '↓' }}
                            @else
                                ▲▼
                            @endif
                        </a>
                    </th>
                    <th>
                        {{-- Kolom periode bisa diurutkan berdasarkan tanggal prediksi --}}
                        <a href="{{ route('prediksi.index', array_merge(request()->all(), ['sort_by' => 'tanggal_mulai_prediksi', 'sort_dir' => ($sortBy === 'tanggal_mulai_prediksi' && $sortDir === 'asc') ? 'desc' : 'asc'])) }}">
                            Periode Prediksi
                            @if($sortBy === 'tanggal_mulai_prediksi')
                                {{ $sortDir === 'asc' ? '↑' : '↓' }}
                            @else
                                ▲▼
                            @endif
                        </a>
                    </th>
                    <th>Hasil Prediksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $i => $run)
                    @php [$mulai, $akhir] = $periodeOf($run); @endphp
                    <tr>
                        <td>{{ $startNo + $i }}</td>
                        <td><span class="kode-item">{{ $run->item->kode_barang ?? '-' }}</span></td>
                        <td class="text-left fw-bold" style="color: #1e293b;">{{ $run->item->nama_barang ?? '-' }}</td>
                        <td><span class="badge-model {{ $badgeFor($run->selected_model) }}">{{ $run->selected_model }}</span></td>
                        <td>
                            <div class="periode-box">
                                <div class="horizon-days">{{ $run->horizon }} hari ke depan</div>
                                <div class="periode-range">
                                    {{ $mulai->format('d M Y') }}
                                    &ndash;
                                    {{ $akhir->format('d M Y') }}
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($run->total_prediksi !== null)
                                <div class="hasil-prediksi">
                                    {{ number_format($run->total_prediksi, 0, ',', '.') }}
                                    <span class="unit-label">total {{ $satuanOf($run) }} ({{ $run->horizon }} hari)</span>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="td-action">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('prediksi.show', $run->id) }}" class="btn-action text-white shadow-sm" style="background-color: #3b82f6;" title="Lihat Detail Prediksi">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg>
                                </a>
                                @if($run->total_prediksi !== null && ceil((float) $run->total_prediksi) > 0)
                                    {{-- Buat Purchase Order dari hasil prediksi (ikon kardus) --}}
                                    <a href="{{ $poUrl($run) }}" class="btn-action text-white shadow-sm" style="background-color: #f97316;" title="Buat Purchase Order">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">{!! $iconBox !!}</svg>
                                    </a>
                                @endif
                                <a href="{{ route('prediksi.pdf', $run->id) }}" target="_blank" class="btn-action text-white shadow-sm" style="background-color: #10b981;" title="Unduh PDF">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">{!! $iconDoc !!}</svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted fw-medium"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="mb-2" style="color: #cbd5e1;" viewBox="0 0 16 16"><path d="M.54 3.87.5 3a2 2 0 0 1 2-2h3.672a2 2 0 0 1 1.414.586l.828.828A2 2 0 0 0 9.828 3h3.982a2 2 0 0 1 1.992 2.181l-.637 7A2 2 0 0 1 13.174 14H2.826a2 2 0 0 1-1.991-1.819l-.637-7a1.99 1.99 0 0 1 .342-1.31zM2.19 4a1 1 0 0 0-.996 1.09l.637 7a1 1 0 0 0 .995.91h10.348a1 1 0 0 0 .995-.91l.637-7A1 1 0 0 0 13.81 4H2.19zm4.69-1.707A1 1 0 0 0 6.172 2H2.5a1 1 0 0 0-1 .981l.006.139C1.72 3.042 1.95 3 2.19 3h5.396l-.707-.707z"/></svg><br>Belum ada riwayat prediksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ================= TAMPILAN HP (kartu + menu titik tiga) ================= --}}
    <div class="mobile-card-list">
        @forelse($data as $run)
            @php [$mulai, $akhir] = $periodeOf($run); @endphp
            <div class="mobile-card-item">
                <div>
                    <div class="mc-title">{{ $run->item->nama_barang ?? '-' }}</div>
                    <div class="mc-sub">
                        <span class="kode-item">{{ $run->item->kode_barang ?? '-' }}</span>
                        <span class="badge-model {{ $badgeFor($run->selected_model) }} ms-1">{{ $run->selected_model }}</span>
                    </div>
                    <div class="mc-sub">
                        {{ $run->horizon }} hari &middot;
                        {{ $mulai->format('d M Y') }}
                        &ndash;
                        {{ $akhir->format('d M Y') }}
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-bold mb-1" style="color:#f97316;">
                        {{ $run->total_prediksi !== null ? number_format($run->total_prediksi, 0, ',', '.') : '-' }}
                        @if($run->total_prediksi !== null)<div class="text-muted fw-normal" style="font-size:11px;">{{ $satuanOf($run) }}</div>@endif
                    </div>
                    <div class="dropdown">
                        <button class="btn-action-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Menu Aksi">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end action-dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('prediksi.show', $run->id) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#3b82f6" viewBox="0 0 16 16"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg> Lihat Detail
                                </a>
                            </li>
                            @if($run->total_prediksi !== null && ceil((float) $run->total_prediksi) > 0)
                                <li>
                                    {{-- Buat Purchase Order dari hasil prediksi (ikon kardus) --}}
                                    <a class="dropdown-item" href="{{ $poUrl($run) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#f97316" viewBox="0 0 16 16">{!! $iconBox !!}</svg> Buat Purchase Order
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a class="dropdown-item" href="{{ route('prediksi.pdf', $run->id) }}" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#10b981" viewBox="0 0 16 16">{!! $iconDoc !!}</svg> Unduh PDF
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted fw-medium">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="mb-2" style="color: #cbd5e1;" viewBox="0 0 16 16"><path d="M.54 3.87.5 3a2 2 0 0 1 2-2h3.672a2 2 0 0 1 1.414.586l.828.828A2 2 0 0 0 9.828 3h3.982a2 2 0 0 1 1.992 2.181l-.637 7A2 2 0 0 1 13.174 14H2.826a2 2 0 0 1-1.991-1.819l-.637-7a1.99 1.99 0 0 1 .342-1.31zM2.19 4a1 1 0 0 0-.996 1.09l.637 7a1 1 0 0 0 .995.91h10.348a1 1 0 0 0 .995-.91l.637-7A1 1 0 0 0 13.81 4H2.19zm4.69-1.707A1 1 0 0 0 6.172 2H2.5a1 1 0 0 0-1 .981l.006.139C1.72 3.042 1.95 3 2.19 3h5.396l-.707-.707z"/></svg><br>
                Belum ada riwayat prediksi.
            </div>
        @endforelse
    </div>

    @php
        $total = $data->total();
        $first = $data->firstItem() ?? ($total ? 1 : 0);
        $last  = $data->lastItem() ?? $total;
    @endphp

    <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="small text-muted mb-2 mb-md-0 fw-medium">
            Menampilkan {{ $first }} - {{ $last }} dari {{ $total }} data
        </div>
        <div>
            {{ $data->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
    // Chip filter: tandai chip yang dipilih (idempotent, aman kalau layout sudah punya handler serupa)
    document.querySelectorAll('#filterPrediksi .filter-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            chip.parentElement.querySelectorAll('.filter-chip').forEach(function (c) { c.classList.remove('active'); });
            chip.classList.add('active');
        });
    });
</script>
@endsection