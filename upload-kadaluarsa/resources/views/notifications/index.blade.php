@extends('layouts.app')
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --raksakti-navy: #1e293b;
        --raksakti-orange: #f97316;
        --raksakti-bg: #f8fafc;
    }

    @keyframes notifFadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .notif-page-wrapper {
        background: var(--raksakti-bg);
        font-family: 'Inter', sans-serif;
        color: #000;
        margin: -1.5rem -0.75rem;
        padding: 1.5rem 0.75rem;
    }

    .notif-page-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        padding: 1.75rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
        animation: notifFadeIn 0.4s ease-out;
    }

    .notif-page-header::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(249,115,22,0.35) 0%, rgba(249,115,22,0) 70%);
        border-radius: 50%;
        pointer-events: none; /* hiasan saja, jangan menghalangi klik tombol */
    }

    /* Isi header di atas hiasan supaya tombol Riwayat bisa diklik */
    .notif-page-header > * { position: relative; z-index: 1; }

    .notif-page-title {
        font-weight: 700;
        font-size: 1.5rem;
        color: #fff;
        margin-bottom: 0.2rem;
        position: relative;
    }

    .notif-page-subtitle {
        color: #94a3b8;
        font-size: 0.88rem;
        position: relative;
    }

    .notif-summary {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .notif-summary-card {
        background: #fff;
        border-radius: 20px;
        padding: 1.25rem 1.4rem;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        animation: notifFadeIn 0.4s ease-out;
    }

    .notif-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.1);
    }

    .notif-summary-card .count {
        font-size: 2rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1;
        letter-spacing: -0.02em;
    }

    .notif-summary-card .label {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 0.2rem;
        font-weight: 600;
    }

    .notif-summary-card .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        background: var(--accent-soft, #eee);
        color: var(--accent, #ccc);
        flex-shrink: 0;
    }

    .notif-filter-bar {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .notif-filter-pill {
        border: none;
        background: #fff;
        color: #475569;
        border-radius: 999px;
        padding: 0.5rem 1.15rem;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }

    .notif-filter-pill:hover {
        background: #fff1e6;
        color: var(--raksakti-orange);
        text-decoration: none;
        transform: translateY(-1px);
    }

    .notif-filter-pill.active {
        background: var(--raksakti-orange);
        color: #fff;
        box-shadow: 0 6px 16px rgba(249, 115, 22, 0.35);
    }

    .notif-card-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .notif-item {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        padding: 1.1rem 1.4rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: nowrap;
        gap: 1rem;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        border: 1px solid transparent;
        animation: notifFadeIn 0.35s ease-out;
    }

    .notif-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.09);
        border-color: var(--accent, #ccc);
    }

    .notif-item.is-read {
        opacity: 0.55;
    }

    .notif-item-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        color: var(--accent-text, #333);
        background: var(--accent-soft, #eee);
        margin-bottom: 0.5rem;
    }

    .notif-item-badge::before {
        content: '●';
        font-size: 0.55rem;
        color: var(--accent, #ccc);
    }

    /* Notifikasi pemulihan: Aman = hijau penuh (tuntas), Membaik = hijau muda + panah (belum tuntas) */
    .notif-item-badge.badge-aman {
        background: #15803d;
        color: #fff;
    }
    .notif-item-badge.badge-aman::before { color: #fff; }
    /* ===== Notifikasi kadaluarsa ===== */
    .notif-kadaluarsa-panel {
        display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;
        background: #ede9fe; color: #5b21b6; border-radius: 14px;
        padding: 0.75rem 1rem; margin-bottom: 1rem; font-size: 0.88rem; font-weight: 600;
    }
    .notif-kadaluarsa-panel a { color: #5b21b6; font-weight: 700; text-decoration: none; white-space: nowrap; }
    .notif-kadaluarsa-panel a:hover { text-decoration: underline; }

    /* Keterangan kecil di samping badge: barang masih bermasalah tapi sudah membaik */
    .notif-item-trend {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 600;
        color: #15803d;
        margin-left: 0.35rem;
    }

    .notif-item-title {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.2rem;
        font-size: 0.98rem;
    }

    .notif-item-message {
        font-size: 0.87rem;
        color: #475569;
        margin-bottom: 0.3rem;
        line-height: 1.4;
    }

    /* Baris info stok + link detail produk */
    .notif-item-stock {
        font-size: 0.8rem;
        color: #334155;
        background: #f8fafc;
        border-radius: 8px;
        padding: 0.35rem 0.6rem;
        margin: 0.35rem 0 0.3rem;
        display: inline-block;
    }
    .notif-item-stock strong { color: #0f172a; }
    .notif-item-link {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--raksakti-orange);
        text-decoration: none;
        margin-bottom: 0.3rem;
    }
    .notif-item-link:hover { text-decoration: underline; color: #ea6a0c; }

    .notif-item-time {
        font-size: 0.76rem;
        color: #94a3b8;
        font-weight: 500;
    }

    /* Kolom teks mengisi sisa ruang, kolom tombol lebarnya tetap */
    .notif-item > div:first-child { flex: 1 1 auto; min-width: 0; }

    .notif-item-actions {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        align-items: stretch;
        flex: 0 0 170px;
    }

    /* Semua tombol di kolom aksi sama lebar dan teksnya di tengah */
    .notif-item-actions > a,
    .notif-item-actions button {
        display: block;
        width: 100%;
        text-align: center;
    }

    .notif-item-actions form {
        margin: 0;
    }

    .notif-btn-primary {
        background: var(--raksakti-orange);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        transition: transform 0.15s ease;
    }

    .notif-btn-primary:hover {
        background: #ea6a0c;
        color: #fff;
        transform: translateY(-1px);
    }

    .notif-btn-ghost {
        background: #f1f5f9;
        color: #334155;
        border: none;
        border-radius: 10px;
        padding: 0.35rem 0.85rem;
        font-size: 0.76rem;
        font-weight: 600;
        transition: all 0.15s ease;
    }

    .notif-btn-ghost:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .notif-empty {
        text-align: center;
        padding: 4rem 1rem;
        color: #64748b;
        background: #fff;
        border-radius: 20px;
        animation: notifFadeIn 0.4s ease-out;
    }

    .notif-empty .icon-circle {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #cbd5e1;
        font-size: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .notif-empty .empty-title {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.25rem;
    }

    /* ===== Kartu ringkasan berwarna (desktop dan HP) ===== */
    .notif-summary-card {
        flex-direction: column;
        justify-content: center;
        text-align: center;
        background: var(--accent-soft, #fff);
        padding: 1.1rem 0.75rem;
    }
    .notif-summary-card .count { color: var(--accent-text, #0f172a); }
    .notif-summary-card .label { color: var(--accent-text, #64748b); }
    .notif-summary-card .icon-circle { display: none; }

    /* ===== Tombol sekunder di header (Riwayat / Kembali) ===== */
    .notif-btn-header {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 10px;
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
    }
    .notif-btn-header:hover { background: rgba(255, 255, 255, 0.22); color: #fff; }

    /* ===== Daftar riwayat ===== */
    .riwayat-cari { display: flex; gap: 0.5rem; margin-bottom: 1rem; flex-wrap: wrap; }
    .riwayat-cari input {
        flex: 1 1 220px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 0.5rem 1rem;
        font-size: 0.88rem;
    }
    .riwayat-chip {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: #fff7ed; color: #9a3412;
        border-radius: 999px; padding: 0.35rem 0.85rem;
        font-size: 0.82rem; font-weight: 600; margin-bottom: 1rem;
    }
    .riwayat-chip a { color: #9a3412; text-decoration: none; font-weight: 700; }
    .riwayat-box { background: #fff; border-radius: 20px; box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05); padding: 0.5rem 1.25rem 1rem; }
    .riwayat-tanggal {
        font-size: 0.78rem; font-weight: 700; color: #64748b;
        text-transform: uppercase; letter-spacing: 0.03em;
        padding: 0.9rem 0 0.4rem; border-bottom: 1px solid #f1f5f9;
    }
    .riwayat-baris {
        display: flex; align-items: baseline; gap: 0.6rem;
        padding: 0.55rem 0; border-bottom: 1px solid #f8fafc;
        font-size: 0.88rem; color: #0f172a;
    }
    .riwayat-dot { width: 10px; height: 10px; border-radius: 50%; flex: 0 0 10px; transform: translateY(1px); }
    .riwayat-jam { color: #64748b; font-variant-numeric: tabular-nums; flex: 0 0 42px; }
    .riwayat-teks { flex: 1 1 auto; min-width: 0; }
    .riwayat-stok { color: #64748b; font-size: 0.8rem; white-space: nowrap; }

    /* ===== Pagination (warna disamakan dengan tema notifikasi) ===== */
    .notif-pagination .pagination { margin-bottom: 0; }
    .notif-pagination .page-link { color: var(--raksakti-navy); border-radius: 8px; margin: 0 2px; }
    .notif-pagination .page-item.active .page-link {
        background-color: var(--raksakti-orange);
        border-color: var(--raksakti-orange);
        color: #fff;
    }

    /* ===== Tampilan HP ===== */
    @media (max-width: 576px) {
        .notif-page-header { padding: 1.25rem 1.25rem; border-radius: 20px; }

        .notif-summary { grid-template-columns: repeat(2, 1fr); gap: 0.6rem; }
        .notif-summary-card {
            flex-direction: column;
            justify-content: center;
            text-align: center;
            padding: 0.85rem 0.4rem;
            border-radius: 16px;
        }
        .notif-summary-card .count { font-size: 1.6rem; }
        .notif-summary-card .label { font-size: 0.72rem; }
        .notif-summary-card { background: var(--accent-soft, #fff); }
        .notif-summary-card .count { color: var(--accent-text, #0f172a); }
        .notif-summary-card .label { color: var(--accent-text, #64748b); }

        .notif-item { padding: 1rem 1.1rem; flex-wrap: wrap; }
        .notif-item-actions { flex: 1 1 100%; }
        .notif-item > div:first-child { width: 100%; }
        .notif-item-actions {
            flex-direction: row;
            flex-wrap: wrap;
            align-items: stretch;
            width: 100%;
            gap: 0.5rem;
        }
        .notif-item-actions > a,
        .notif-item-actions > form { flex: 1 1 130px; margin: 0; }
        .notif-item-actions > a,
        .notif-item-actions button {
            display: block;
            width: 100%;
            text-align: center;
            padding: 0.6rem 0.9rem;
        }
    }
</style>

<div class="notif-page-wrapper">
<div class="container py-4">

    <div class="notif-page-header">
        <div>
            <h4 class="notif-page-title mb-0">{{ $isRiwayat ? 'Riwayat Notifikasi' : 'Notifikasi Stok' }}</h4>
            <div class="notif-page-subtitle">{{ $isRiwayat ? 'Semua perubahan status stok yang pernah tercatat' : 'Pantau status stok yang perlu perhatian' }}</div>
            @if(!$isRiwayat)
                <div class="notif-page-subtitle" style="font-size: 0.78rem; opacity: 0.75;">Menampilkan status terbaru tiap barang.</div>
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if($isRiwayat)
                <a href="{{ route('notifications.index') }}" class="notif-btn-header text-decoration-none">&larr; Kembali ke Notifikasi</a>
            @else
                {{-- Satu-satunya pintu ke riwayat SEMUA barang --}}
                <a href="{{ route('notifications.index', ['tab' => 'riwayat']) }}" class="notif-btn-header text-decoration-none">Riwayat</a>
                @if($stockNotifications->isNotEmpty())
                    <form method="POST" action="{{ route('stock-notifications.markAllRead') }}">
                        @csrf
                        <button type="submit" class="notif-btn-primary">Tandai Semua Dibaca</button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    {{-- Ringkasan jumlah per status (hanya di tampilan utama, bukan di riwayat) --}}
    @if(!$isRiwayat)
    <div class="notif-summary">
        <div class="notif-summary-card" style="--accent:#0dcaf0; --accent-soft:#e0f7fa; --accent-text:#0e7490;">
            <div>
                <div class="count">{{ $levelCounts['info'] ?? 0 }}</div>
                <div class="label">Rendah</div>
            </div>
            <div class="icon-circle"><i class="fa-solid fa-circle-info"></i></div>
        </div>
        <div class="notif-summary-card" style="--accent:#f5b301; --accent-soft:#fef3c7; --accent-text:#92400e;">
            <div>
                <div class="count">{{ $levelCounts['warning'] ?? 0 }}</div>
                <div class="label">Kritis</div>
            </div>
            <div class="icon-circle"><i class="fa-solid fa-triangle-exclamation"></i></div>
        </div>
        <div class="notif-summary-card" style="--accent:#dc3545; --accent-soft:#fee2e2; --accent-text:#b91c1c;">
            <div>
                <div class="count">{{ $levelCounts['critical'] ?? 0 }}</div>
                <div class="label">Habis</div>
            </div>
            <div class="icon-circle"><i class="fa-solid fa-box-open"></i></div>
        </div>
        <div class="notif-summary-card" style="--accent:#7c3aed; --accent-soft:#ede9fe; --accent-text:#5b21b6;">
            <div>
                <div class="count">{{ $levelCounts['kadaluarsa'] ?? 0 }}</div>
                <div class="label">Kadaluarsa</div>
            </div>
            <div class="icon-circle"><i class="fa-solid fa-hourglass-end"></i></div>
        </div>
    </div>
    @endif

    @if(!$isRiwayat)

    {{-- Filter pill --}}
    <div class="notif-filter-bar">
        <a href="{{ route('notifications.index') }}" class="notif-filter-pill {{ !$statusFilter ? 'active' : '' }}">Semua</a>
        <a href="{{ route('notifications.index', ['status' => 'info']) }}" class="notif-filter-pill {{ $statusFilter === 'info' ? 'active' : '' }}">Rendah</a>
        <a href="{{ route('notifications.index', ['status' => 'warning']) }}" class="notif-filter-pill {{ $statusFilter === 'warning' ? 'active' : '' }}">Kritis</a>
        <a href="{{ route('notifications.index', ['status' => 'critical']) }}" class="notif-filter-pill {{ $statusFilter === 'critical' ? 'active' : '' }}">Habis</a>
        <a href="{{ route('notifications.index', ['status' => 'kadaluarsa']) }}" class="notif-filter-pill {{ $statusFilter === 'kadaluarsa' ? 'active' : '' }}">Kadaluarsa</a>
    </div>

    {{-- Di filter "Semua": pengingat singkat kalau ada barang segera/sudah kadaluarsa --}}
    @if(!$statusFilter && ($levelCounts['kadaluarsa'] ?? 0) > 0)
        <div class="notif-kadaluarsa-panel">
            <span>&#9203; {{ $levelCounts['kadaluarsa'] }} barang segera atau sudah kadaluarsa.</span>
            <a href="{{ route('notifications.index', ['status' => 'kadaluarsa']) }}">Lihat &rarr;</a>
        </div>
    @endif

    @if($statusFilter !== 'kadaluarsa')

    {{-- Daftar notifikasi --}}
    @if($stockNotifications->isEmpty())
        <div class="notif-empty">
            <div>Tidak ada notifikasi untuk filter ini.</div>
        </div>
    @else
        <div class="notif-card-list">
            @foreach($stockNotifications as $notif)
                @php
                    // Badge selalu menunjukkan status barang SEKARANG.
                    // Notifikasi pemulihan (type = resolution) disimpan dengan level 'info',
                    // jadi untuk pemulihan statusnya diambil dari status terkini barang:
                    //  - sudah Aman      -> badge hijau "AMAN"
                    //  - masih Rendah/Kritis -> badge sesuai status itu + keterangan kecil "↗ membaik"
                    $isPemulihan = $notif->type === 'resolution';
                    $statusSekarang = $notif->status_terkini ?? null;
                    $isAmanKembali = $isPemulihan
                        && ($statusSekarang === 'aman' || ($statusSekarang === null && $notif->is_resolved));
                    $isMembaik = $isPemulihan && !$isAmanKembali;

                    $levelTampil = $isMembaik
                        ? (['rendah' => 'info', 'kritis' => 'warning', 'habis' => 'critical'][$statusSekarang] ?? 'info')
                        : $notif->level;

                    $colors = $isAmanKembali
                        ? ['accent' => '#16a34a', 'soft' => '#dcfce7', 'text' => '#15803d']
                        : match($levelTampil) {
                        'critical' => ['accent' => '#dc3545', 'soft' => '#fee2e2', 'text' => '#b91c1c'],
                        'warning'  => ['accent' => '#f5b301', 'soft' => '#fef3c7', 'text' => '#92400e'],
                        default    => ['accent' => '#0dcaf0', 'soft' => '#e0f7fa', 'text' => '#0e7490'],
                    };
                    $badgeClass = $isAmanKembali ? 'badge-aman' : '';
                    $levelLabel = $isAmanKembali
                        ? 'Aman'
                        : match($levelTampil) {
                        'critical' => 'Habis',
                        'warning'  => 'Kritis',
                        default    => 'Rendah',
                    };

                    // Notifikasi lama disimpan dengan teks "item #{kode}" -- ganti
                    // jadi nama barang asli untuk tampilan, tanpa mengubah data
                    // tersimpan (yang tetap dipakai apa adanya oleh logic lain).
                    [$displayTitle, $displayMessage] = \App\Services\AdaptiveThresholdService::teksTampil($notif, $notif->nama_barang);
                @endphp
                <div class="notif-item {{ $notif->is_read ? 'is-read' : '' }}" style="--accent: {{ $colors['accent'] }}; --accent-soft: {{ $colors['soft'] }}; --accent-text: {{ $colors['text'] }};">
                    <div>
                        <span class="notif-item-badge {{ $badgeClass }}">{{ $levelLabel }}</span>
                        @if($isMembaik)
                            <span class="notif-item-trend">&#8599; membaik</span>
                        @endif
                        <div class="notif-item-title">{{ $displayTitle }}</div>
                        <div class="notif-item-message">{{ $displayMessage }}</div>
                        <div>
                            <span class="notif-item-stock">
                                📦 Stok saat ini: <strong>{{ number_format($notif->stok_saat_ini, 0, ',', '.') }}</strong>
                                @if($notif->punya_batas)
                                    &middot; Batas Rendah: <strong>{{ number_format($notif->batas_rendah, 0, ',', '.') }}</strong>
                                    &middot; Batas Kritis: <strong>{{ number_format($notif->batas_kritis, 0, ',', '.') }}</strong>
                                @else
                                    &middot; Tidak ada pemakaian 30 hari terakhir
                                @endif
                            </span>
                        </div>
                        @if(!$isAmanKembali)
                            <a href="{{ route('item.show', $notif->item_id) }}" class="notif-item-link">Lihat detail produk &rarr;</a>
                            <span class="text-muted mx-1">&middot;</span>
                        @endif
                        <a href="{{ route('notifications.index', ['tab' => 'riwayat', 'barang' => $notif->item_id]) }}" class="notif-item-link">Riwayat barang ini &rarr;</a>
                        <div class="notif-item-time">{{ \Carbon\Carbon::parse($notif->created_at)->locale('id')->diffForHumans() }}</div>
                    </div>
                    <div class="notif-item-actions">
                        {{-- Barang yang masih Rendah/Kritis/Habis (termasuk yang baru membaik)
                             diberi tombol Tambah Stok; barang yang sudah Aman cukup Lihat Detail --}}
                        @if(!$isAmanKembali)
                            <a href="{{ route('barang-masuk.create', ['kode_barang' => $notif->item_id]) }}" class="notif-btn-primary text-decoration-none">
                                Tambah Stok
                            </a>
                        @else
                            <a href="{{ route('item.show', $notif->item_id) }}" class="notif-btn-ghost text-decoration-none">
                                Lihat Detail
                            </a>
                        @endif

                        @if(!$notif->is_read)
                            <form method="POST" action="{{ route('stock-notifications.markRead', $notif->id) }}">
                                @csrf
                                <button type="submit" class="notif-btn-ghost">Tandai Dibaca</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('stock-notifications.markUnread', $notif->id) }}">
                                @csrf
                                <button type="submit" class="notif-btn-ghost">Tandai Belum Dibaca</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination: maksimal 10 notifikasi per halaman --}}
        <div class="notif-pagination mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="small text-muted fw-medium">
                Menampilkan {{ $stockNotifications->firstItem() }} - {{ $stockNotifications->lastItem() }} dari {{ $stockNotifications->total() }} notifikasi
            </div>
            <div>
                {{ $stockNotifications->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif

    @else
    {{-- ===================== DAFTAR KADALUARSA ===================== --}}
    @if($kadaluarsaList->isEmpty())
        <div class="notif-empty">
            <div>Tidak ada barang yang segera atau sudah kadaluarsa.</div>
        </div>
    @else
        <div class="notif-card-list">
            @foreach($kadaluarsaList as $exp)
                @php
                    $tglExp  = \Carbon\Carbon::parse($exp->tanggal_kadaluarsa)->startOfDay();
                    $selisih = \Carbon\Carbon::today()->diffInDays($tglExp, false); // + = masih ke depan
                    $tglTeks = $tglExp->locale('id')->translatedFormat('j F Y');
                    $sudah   = $exp->status === 'kadaluarsa';

                    $warnaExp = $sudah
                        ? ['accent' => '#7c3aed', 'soft' => '#ede9fe', 'text' => '#5b21b6']
                        : ['accent' => '#ea580c', 'soft' => '#ffedd5', 'text' => '#9a3412'];

                    if ($sudah) {
                        $judulExp = 'Stok ' . $exp->nama_barang . ' sudah kadaluarsa';
                        $pesanExp = 'Kadaluarsa sejak ' . $tglTeks . ' (' . abs($selisih) . ' hari lalu). '
                                  . 'Pisahkan barangnya dan catat sebagai Penghapusan di Barang Keluar.';
                    } else {
                        $kapan = $selisih <= 0 ? 'hari ini' : ($selisih == 1 ? 'besok' : 'dalam ' . $selisih . ' hari');
                        $judulExp = 'Stok ' . $exp->nama_barang . ' kadaluarsa ' . $kapan;
                        $pesanExp = 'Tanggal kadaluarsa ' . $tglTeks . '. Gunakan atau jual barang ini lebih dulu.';
                    }
                @endphp
                <div class="notif-item {{ $exp->is_read ? 'is-read' : '' }}" style="--accent: {{ $warnaExp['accent'] }}; --accent-soft: {{ $warnaExp['soft'] }}; --accent-text: {{ $warnaExp['text'] }};">
                    <div>
                        <span class="notif-item-badge">{{ $sudah ? 'Kadaluarsa' : 'Segera Kadaluarsa' }}</span>
                        <div class="notif-item-title">{{ $judulExp }}</div>
                        <div class="notif-item-message">{{ $pesanExp }}</div>
                        <div>
                            <span class="notif-item-stock">
                                @if($exp->jumlah_kadaluarsa > 0)
                                    &#9203; Sudah kadaluarsa: <strong>{{ number_format($exp->jumlah_kadaluarsa, 0, ',', '.') }}</strong>
                                @endif
                                @if($exp->jumlah_kadaluarsa > 0 && $exp->jumlah_segera > 0) &middot; @endif
                                @if($exp->jumlah_segera > 0)
                                    Segera kadaluarsa (&le; 30 hari): <strong>{{ number_format($exp->jumlah_segera, 0, ',', '.') }}</strong>
                                @endif
                                &middot; Lokasi: <strong>{{ $exp->lokasi }}</strong>
                            </span>
                        </div>
                        <a href="{{ route('item.show', $exp->item_id) }}" class="notif-item-link">Lihat detail produk &rarr;</a>
                        <div class="notif-item-time">Tercatat {{ \Carbon\Carbon::parse($exp->created_at)->locale('id')->diffForHumans() }}</div>
                    </div>
                    <div class="notif-item-actions">
                        @if($sudah)
                            <a href="{{ route('barang-keluar.create', ['kode_barang' => $exp->item_id, 'catatan' => 'Penghapusan']) }}" class="notif-btn-primary text-decoration-none">
                                Catat Pengeluaran
                            </a>
                        @else
                            <a href="{{ route('item.show', $exp->item_id) }}" class="notif-btn-ghost text-decoration-none">
                                Lihat Detail
                            </a>
                        @endif

                        @if(!$exp->is_read)
                            <form method="POST" action="{{ route('notifikasi-kadaluarsa.read', $exp->item_id) }}">
                                @csrf
                                <button type="submit" class="notif-btn-ghost">Tandai Dibaca</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('notifikasi-kadaluarsa.unread', $exp->item_id) }}">
                                @csrf
                                <button type="submit" class="notif-btn-ghost">Tandai Belum Dibaca</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="notif-pagination mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="small text-muted fw-medium">
                Menampilkan {{ $kadaluarsaList->firstItem() }} - {{ $kadaluarsaList->lastItem() }} dari {{ $kadaluarsaList->total() }} barang
            </div>
            <div>
                {{ $kadaluarsaList->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
    @endif

    @else
    {{-- ===================== TAB RIWAYAT ===================== --}}
    <form method="GET" action="{{ route('notifications.index') }}" class="riwayat-cari">
        <input type="hidden" name="tab" value="riwayat">
        @if($barangDipilih)<input type="hidden" name="barang" value="{{ $barangDipilih }}">@endif
        <input type="text" name="cari" value="{{ $cariBarang }}" placeholder="Cari nama barang...">
        <button type="submit" class="notif-btn-primary">Cari</button>
    </form>

    @if($barangDipilih)
        <div class="riwayat-chip">
            Riwayat: {{ $namaBarangDipilih ?? $barangDipilih }}
            <a href="{{ route('notifications.index', ['tab' => 'riwayat']) }}" title="Tampilkan semua barang">&times;</a>
        </div>
    @endif

    @if($riwayat->isEmpty())
        <div class="notif-empty">
            <div>Belum ada riwayat notifikasi{{ $cariBarang !== '' ? ' untuk "' . $cariBarang . '"' : '' }}.</div>
        </div>
    @else
        <div class="riwayat-box">
            @php $tanggalSebelumnya = null; @endphp
            @foreach($riwayat as $r)
                @php
                    $waktu = \Carbon\Carbon::parse($r->created_at)->locale('id');
                    $labelTanggal = $waktu->isToday() ? 'Hari ini'
                        : ($waktu->isYesterday() ? 'Kemarin' : $waktu->translatedFormat('j F Y'));
                    [$judulRiwayat] = \App\Services\AdaptiveThresholdService::teksTampil($r, $r->nama_barang);
                    $warnaRiwayat = $r->type === 'resolution'
                        ? '#16a34a'
                        : match($r->level) {
                            'critical' => '#dc3545',
                            'warning'  => '#f5b301',
                            default    => '#0dcaf0',
                        };
                @endphp

                @if($labelTanggal !== $tanggalSebelumnya)
                    <div class="riwayat-tanggal">{{ $labelTanggal }}</div>
                    @php $tanggalSebelumnya = $labelTanggal; @endphp
                @endif

                <div class="riwayat-baris">
                    <span class="riwayat-dot" style="background: {{ $warnaRiwayat }};"></span>
                    <span class="riwayat-jam">{{ $waktu->format('H.i') }}</span>
                    <span class="riwayat-teks">{{ $judulRiwayat }}</span>
                    {{-- Stok saat status berubah (pengingat tidak punya stok baru sendiri, jadi tidak ditampilkan) --}}
                    @if($r->type !== 'reminder' && $r->stock_snapshot !== null)
                        <span class="riwayat-stok">stok {{ number_format((float) $r->stock_snapshot, 0, ',', '.') }}</span>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="notif-pagination mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="small text-muted fw-medium">
                Menampilkan {{ $riwayat->firstItem() }} - {{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} riwayat
            </div>
            <div>
                {{ $riwayat->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
    @endif
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const savedScroll = sessionStorage.getItem('notif_scroll_pos');
        if (savedScroll !== null) {
            window.scrollTo(0, parseInt(savedScroll, 10));
            sessionStorage.removeItem('notif_scroll_pos');
        }

        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                sessionStorage.setItem('notif_scroll_pos', window.scrollY);
            });
        });
    });
</script>
@endsection