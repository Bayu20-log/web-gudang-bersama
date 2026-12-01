@extends('layouts.app')
@section('content')

<style>
    /* ===== Gaya dasar disamakan dengan form Barang Keluar ===== */
    .btn-orange { background-color: #f97316; color: #fff; border: none; transition: 0.3s; }
    .btn-orange:hover { background-color: #ea580c; color: #fff; }
    .form-label { font-weight: 500; color: #4b5563; }
    .readonly-bg { background-color: #e2e8f0 !important; cursor: not-allowed; }

    /* ===== Stepper ===== */
    .pc-stepper { display: flex; align-items: center; margin-bottom: 1.5rem; }
    .pc-step { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .pc-step-dot {
        width: 28px; height: 28px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem; font-weight: 700; flex-shrink: 0;
        border: 1.5px solid #d1d5db; color: #9ca3af; background: #fff;
    }
    .pc-step-label { font-size: 0.85rem; font-weight: 500; color: #9ca3af; white-space: nowrap; }
    .pc-step--current .pc-step-dot { border-color: #f97316; color: #f97316; background: #fff7ed; }
    .pc-step--current .pc-step-label { color: #374151; font-weight: 600; }
    .pc-step--done .pc-step-dot { border-color: #f97316; background: #f97316; color: #fff; }
    .pc-step--done .pc-step-label { color: #4b5563; }
    .pc-step-line { flex: 1; height: 1.5px; background: #e5e7eb; margin: 0 10px; min-width: 20px; }
    .pc-step-line--done { background: #f97316; }

    /* ===== Search item ===== */
    .item-search-wrapper { position: relative; }
    .item-search-wrapper input[type="text"] { padding-left: 38px; padding-right: 36px; }
    .item-search-wrapper input[type="text"]:focus {
        border-color: #f97316; box-shadow: 0 0 0 0.2rem rgba(249, 115, 22, 0.2);
    }
    .item-search-icon {
        position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
        color: #9ca3af; pointer-events: none; font-size: 0.875rem;
    }
    .item-search-results {
        display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 50;
        background: #fff; border: 1px solid #dee2e6; border-radius: 0.375rem;
        max-height: 280px; overflow-y: auto; box-shadow: 0 10px 24px -8px rgba(17, 24, 39, 0.15);
    }
    .item-search-results.show { display: block; }
    .item-search-result {
        padding: 10px 14px; cursor: pointer; border-bottom: 1px solid #f3f4f6;
        display: flex; align-items: center; gap: 10px;
    }
    .item-search-result:last-child { border-bottom: none; }
    .item-search-result:hover, .item-search-result.active { background: #fff7ed; }
    .item-search-result .item-kode {
        font-family: 'Courier New', monospace; font-size: 0.75rem; color: #6b7280;
        background: #f3f4f6; padding: 3px 7px; border-radius: 5px; flex-shrink: 0;
    }
    .item-search-result .item-nama { font-size: 0.9rem; color: #374151; }
    .item-search-empty { padding: 16px; text-align: center; color: #9ca3af; font-size: 0.85rem; }
    .item-search-clear {
        position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
        background: none; border: none; color: #9ca3af; font-size: 20px;
        cursor: pointer; display: none; line-height: 1; padding: 4px;
    }
    .item-search-clear.show { display: block; }

    /* ===== Empty state ===== */
    .pc-empty {
        text-align: center; padding: 40px 20px; background: #f8f9fa;
        border: 1px dashed #d1d5db; border-radius: 0.5rem; margin-top: 1rem;
    }
    .pc-empty-icon { font-size: 34px; margin-bottom: 10px; }
    .pc-empty h5 { font-weight: 700; color: #374151; margin-bottom: 6px; }
    .pc-empty p { color: #6b7280; max-width: 420px; margin: 0 auto 24px; font-size: 0.9rem; }
    .pc-flow { display: flex; justify-content: center; max-width: 680px; margin: 0 auto; }
    .pc-flow-step { flex: 1; max-width: 150px; padding: 0 8px; }
    .pc-flow-num {
        width: 24px; height: 24px; border-radius: 50%; background: #fff;
        border: 1.5px solid #f97316; color: #f97316; font-size: 0.75rem; font-weight: 700;
        display: flex; align-items: center; justify-content: center; margin: 0 auto 8px;
    }
    .pc-flow-title { font-weight: 600; font-size: 0.8rem; color: #374151; margin-bottom: 3px; }
    .pc-flow-desc { font-size: 0.75rem; color: #6b7280; line-height: 1.4; }

    /* ===== Card ===== */
    .pc-card { background: #fff; border: 1px solid #dee2e6; border-radius: 0.5rem; margin-bottom: 1.25rem; overflow: hidden; }
    .pc-card-header { padding: 14px 20px; border-bottom: 1px solid #dee2e6; background: #f8f9fa; font-size: 0.9rem; color: #4b5563; }
    .pc-card-header strong { color: #374151; }
    .pc-card-body { padding: 20px; }
    .pc-hint { font-size: 0.8rem; color: #6b7280; margin-top: 0.75rem; line-height: 1.4; }

    /* ===== Ringkasan tanggal terkunci ===== */
    .pc-locked {
        background: #fff7ed; border: 1px solid #fed7aa; border-radius: 0.5rem;
        padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 8px; margin-bottom: 1.25rem; font-size: 0.9rem;
    }
    .pc-locked strong { color: #374151; }
    .pc-badge-backtest {
        display: inline-flex; align-items: center; background: #fffbeb; color: #b45309;
        font-size: 0.7rem; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        margin-left: 6px; border: 1px solid #fde68a;
    }
    .pc-link-btn { font-size: 0.85rem; font-weight: 600; color: #f97316; text-decoration: none; white-space: nowrap; }
    .pc-link-btn:hover { color: #ea580c; text-decoration: underline; }

    /* ===== Pilihan model (kartu radio) ===== */
    .model-list { padding: 16px 20px 6px; display: flex; flex-direction: column; gap: 10px; }
    .model-option { display: block; margin: 0; cursor: pointer; position: relative; }
    .model-option input[type="radio"] {
        position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none;
    }
    .model-option-body {
        display: flex; align-items: center; gap: 14px; padding: 14px 16px;
        border: 1.5px solid #e5e7eb; border-radius: 12px; background: #fff; transition: 0.15s;
    }
    .model-option:hover .model-option-body { border-color: #fdba74; }
    .model-radio-dot {
        width: 20px; height: 20px; border-radius: 50%; border: 2px solid #d1d5db; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; transition: 0.15s;
    }
    .model-radio-dot::after {
        content: ''; width: 10px; height: 10px; border-radius: 50%; background: #f97316;
        transform: scale(0); transition: transform 0.15s;
    }
    .model-option input:checked + .model-option-body {
        border-color: #f97316; background: #fff7ed; box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.12);
    }
    .model-option input:checked + .model-option-body .model-radio-dot { border-color: #f97316; }
    .model-option input:checked + .model-option-body .model-radio-dot::after { transform: scale(1); }
    .model-option input:focus-visible + .model-option-body { outline: 2px solid #f97316; outline-offset: 2px; }

    .model-info { flex: 1; min-width: 0; }
    .model-name { font-weight: 700; color: #374151; font-size: 0.98rem; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .model-desc { font-size: 0.75rem; color: #9ca3af; font-weight: 400; margin-top: 1px; }
    .model-bar { height: 6px; background: #f3f4f6; border-radius: 999px; margin-top: 9px; overflow: hidden; }
    .model-bar > span { display: block; height: 100%; background: #d1d5db; border-radius: 999px; }
    .model-option--rec .model-bar > span { background: #22c55e; }

    .model-rmse { text-align: right; flex-shrink: 0; min-width: 64px; }
    .model-rmse-label { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.04em; color: #9ca3af; font-weight: 600; }
    .model-rmse-value { font-size: 1.2rem; font-weight: 800; color: #1f2937; line-height: 1.2; }

    .pc-badge-rec {
        display: inline-flex; align-items: center; gap: 4px; background: #f0fdf4; color: #15803d;
        border: 1px solid #bbf7d0; font-size: 0.7rem; font-weight: 700;
        padding: 2px 8px; border-radius: 999px; white-space: nowrap;
    }
    .pc-table-foot {
        padding: 10px 20px 16px; color: #9ca3af; font-size: 0.78rem; line-height: 1.5;
    }

    /* ===== Tampilan bagian atas yang lebih clean ===== */
    .pc-back { display: inline-flex; align-items: center; gap: 6px; color: #6b7280; font-size: 0.85rem; text-decoration: none; margin-bottom: 8px; }
    .pc-back:hover { color: #f97316; }
    .item-search-wrapper input[type="text"] {
        height: 48px; border-radius: 12px; border: 1.5px solid #e5e7eb; background: #fff;
        font-weight: 500; color: #1f2937; box-shadow: 0 1px 2px rgba(17,24,39,0.04);
    }
    .item-search-icon { width: 16px; height: 16px; }

    .pc-card--clean { border: 1px solid #eef0f3; border-radius: 14px; box-shadow: 0 4px 16px rgba(17,24,39,0.04); }
    .sel-head {
        display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
        padding: 18px 22px; border-bottom: 1px solid #f1f3f5;
    }
    .sel-icon {
        width: 42px; height: 42px; border-radius: 12px; background: #fff7ed; color: #f97316;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .sel-main { flex: 1; min-width: 160px; }
    .sel-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; font-weight: 600; }
    .sel-name { font-size: 1.05rem; font-weight: 700; color: #1f2937; line-height: 1.3; }
    .sel-chips { display: flex; gap: 8px; flex-wrap: wrap; }
    .pc-chip {
        display: inline-flex; align-items: center; gap: 5px; background: #f3f4f6; color: #4b5563;
        font-size: 0.75rem; font-weight: 600; padding: 4px 10px; border-radius: 999px; white-space: nowrap;
    }
    .pc-chip--orange { background: #fff7ed; color: #c2410c; }
    .pc-chip svg { width: 12px; height: 12px; }

    .pc-card--clean .pc-card-body { padding: 20px 22px; }
    .pc-card--clean .form-control { height: 44px; border-radius: 10px; border: 1.5px solid #e5e7eb; background: #fff !important; }
    .pc-card--clean .form-control:focus { border-color: #f97316; box-shadow: 0 0 0 0.2rem rgba(249,115,22,0.15); }
    .pc-card--clean .form-label { font-size: 0.82rem; margin-bottom: 6px; }
    .btn-cta {
        height: 44px; border-radius: 10px; padding: 0 22px; white-space: nowrap;
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-cta svg { width: 16px; height: 16px; }

    .pc-rules { list-style: none; margin: 16px 0 0; padding: 12px 14px; background: #f9fafb; border-radius: 10px; display: grid; gap: 6px; }
    .pc-rules li { font-size: 0.78rem; color: #6b7280; line-height: 1.45; display: flex; gap: 8px; }
    .pc-rules li::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: #f97316; margin-top: 7px; flex-shrink: 0; }
    .pc-rules strong { color: #374151; font-weight: 600; }

    .pc-locked { border-radius: 12px; padding: 12px 16px; }
    .pc-locked-main { display: flex; align-items: center; gap: 12px; }
    .pc-locked-icon {
        width: 36px; height: 36px; border-radius: 10px; background: #fff; border: 1px solid #fed7aa; color: #f97316;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .pc-locked-label { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.05em; color: #b45309; font-weight: 700; }
    .pc-locked-range { font-size: 0.92rem; color: #374151; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .pc-locked-range .arrow { color: #f97316; font-weight: 700; }
    .pc-badge-backtest { margin-left: 0; }

    .pc-notice {
        display: flex; gap: 12px; align-items: flex-start; padding: 13px 16px; border-radius: 12px;
        margin-bottom: 1.25rem; border: 1px solid transparent;
    }
    .pc-notice svg { width: 20px; height: 20px; flex-shrink: 0; margin-top: 1px; }
    .pc-notice-title { font-weight: 700; font-size: 0.88rem; margin-bottom: 2px; }
    .pc-notice-text { font-size: 0.82rem; line-height: 1.5; }
    .pc-notice--warn { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .pc-notice--warn svg { color: #d97706; }
    .pc-notice--warn a { color: #b45309; font-weight: 700; }

    .pc-notice-mini {
        display: inline-flex; align-items: center; gap: 8px; margin: 4px 0 12px;
        background: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 999px;
        padding: 6px 14px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: 0.15s;
    }
    .pc-notice-mini:hover { background: #fef3c7; border-color: #fcd34d; }
    .pc-notice-mini svg { width: 16px; height: 16px; color: #d97706; flex-shrink: 0; }
    .pc-notice-mini-more { font-weight: 500; font-size: 0.75rem; color: #b45309; text-decoration: underline; }

    /* ===== Loading overlay ===== */
    #calc-overlay {
        display: none; position: fixed; inset: 0; background: rgba(17, 24, 39, 0.72);
        z-index: 9999; align-items: center; justify-content: center; padding: 16px;
    }
    #calc-overlay .calc-box {
        background: #fff; border-radius: 14px; padding: 28px 30px; width: 100%; max-width: 340px;
        text-align: center; box-shadow: 0 20px 40px -12px rgba(0,0,0,0.3);
    }
    #calc-overlay .spinner {
        width: 42px; height: 42px; border: 3.5px solid #e5e7eb; border-top-color: #f97316;
        border-radius: 50%; margin: 0 auto 16px; animation: calc-spin 0.8s linear infinite;
    }
    @keyframes calc-spin { to { transform: rotate(360deg); } }
    #calc-overlay .calc-phase { font-weight: 600; font-size: 0.95rem; color: #374151; min-height: 22px; transition: opacity 0.2s ease; }
    #calc-overlay .calc-subtext { font-size: 0.8rem; color: #9ca3af; margin-top: 5px; }
    #calc-overlay .calc-progress { margin-top: 15px; height: 5px; border-radius: 4px; background: #e5e7eb; overflow: hidden; }
    #calc-overlay .calc-progress-bar { height: 100%; background: #f97316; width: 0%; transition: width 0.4s ease; }

    /* ===== Tampilan HP ===== */
    @media (max-width: 767.98px) {
        h3.page-title { font-size: 1.35rem; }
        .form-control, .form-select { font-size: 16px; } /* cegah auto-zoom di iOS */
        .pc-card-body, .pc-card--clean .pc-card-body { padding: 16px; }
        .sel-head { padding: 14px 16px; }
        .btn-cta { width: 100%; }
        .pc-card-header { padding: 12px 16px; }
        .model-list { padding: 14px 14px 4px; }
        .model-option-body { padding: 12px 12px; gap: 10px; }
        .pc-table-foot { padding: 10px 16px 14px; }
        .pc-step-label { display: none; }
        .pc-flow { flex-wrap: wrap; }
        .pc-flow-step { flex: 1 1 45%; max-width: none; margin-bottom: 16px; }
        .pc-locked { flex-direction: column; align-items: flex-start; }
        .form-btn-row { flex-direction: column-reverse; }
        .form-btn-row .btn { width: 100%; padding-top: 0.6rem; padding-bottom: 0.6rem; }
    }
</style>

<div class="container mt-2 mb-5">
    <a href="{{ route('prediksi.index') }}" class="pc-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Kembali ke Riwayat Prediksi
    </a>
    <h3 class="fw-bold mb-4 page-title" style="color: #374151;">Buat Prediksi Barang Keluar</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @elseif(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php
        $hasDuplicate = !empty($duplicateRunId ?? null);
        // Kalau tanggal valid tapi peramalannya sudah ada (duplikat), user tetap di step pilih tanggal
        $datesLocked = !$dateError && !$hasDuplicate && $tanggalMulai && $tanggalAkhir
            && request()->query('tanggal_mulai') && request()->query('tanggal_akhir');
        $stepItemState = $kodeBarang ? 'done' : 'current';
        $stepTanggalState = !$kodeBarang ? 'upcoming' : ($datesLocked ? 'done' : 'current');
        $stepFinalState = $datesLocked ? 'current' : 'upcoming';
    @endphp

    {{-- Stepper: pilih item -> pilih tanggal -> bandingkan & simpan --}}
    <div class="pc-stepper">
        <div class="pc-step pc-step--{{ $stepItemState }}">
            <span class="pc-step-dot">{{ $kodeBarang ? '✓' : '1' }}</span>
            <span class="pc-step-label">Pilih Item</span>
        </div>
        <div class="pc-step-line {{ $kodeBarang ? 'pc-step-line--done' : '' }}"></div>
        <div class="pc-step pc-step--{{ $stepTanggalState }}">
            <span class="pc-step-dot">{{ $datesLocked ? '✓' : '2' }}</span>
            <span class="pc-step-label">Pilih Tanggal</span>
        </div>
        <div class="pc-step-line {{ $datesLocked ? 'pc-step-line--done' : '' }}"></div>
        <div class="pc-step pc-step--{{ $stepFinalState }}">
            <span class="pc-step-dot">3</span>
            <span class="pc-step-label">Bandingkan &amp; Simpan</span>
        </div>
    </div>

    {{-- STEP 1: Pilih Item (search/autocomplete) --}}
    <form method="GET" action="{{ route('prediksi.create') }}" class="mb-4" id="form-pilih-item">
        <label for="item-search" class="form-label">Pilih Item yang Akan Diprediksi <span class="text-danger">*</span></label>

        {{-- Peringatan data histori sedikit: tombol ringkas, detail muncul di pop up saat diklik --}}
        @if ($datesLocked && !empty($feasible ?? null) && !empty($isThin ?? null))
            <div>
                <button type="button" class="pc-notice-mini" onclick="showDataSedikitInfo()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                    Data histori masih sedikit
                </button>
            </div>
        @endif

        <div class="item-search-wrapper">
            <svg class="item-search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="item-search" class="form-control" autocomplete="off"
                   placeholder="Ketik nama atau kode item..."
                   value="{{ $selectedItem ? $selectedItem->kode_barang . ' - ' . $selectedItem->nama_barang : '' }}">
            <button type="button" class="item-search-clear" id="item-search-clear">&times;</button>
            <div class="item-search-results" id="item-search-results"></div>
        </div>
        <input type="hidden" name="kode_barang" id="kode_barang" value="{{ $kodeBarang }}">
    </form>

    @if (!$kodeBarang)
        <div class="pc-empty">
            <div class="pc-empty-icon">📦</div>
            <h5>Belum ada item yang dipilih</h5>
            <p>Pilih salah satu item di atas untuk mulai membuat prediksi kebutuhan stok.</p>
            <div class="pc-flow">
                <div class="pc-flow-step">
                    <div class="pc-flow-num">1</div>
                    <div class="pc-flow-title">Pilih Item</div>
                    <div class="pc-flow-desc">Sistem ambil histori barang keluar item tersebut</div>
                </div>
                <div class="pc-flow-step">
                    <div class="pc-flow-num">2</div>
                    <div class="pc-flow-title">Pilih Tanggal</div>
                    <div class="pc-flow-desc">Tentukan rentang tanggal yang mau diprediksi</div>
                </div>
                <div class="pc-flow-step">
                    <div class="pc-flow-num">3</div>
                    <div class="pc-flow-title">Pilih &amp; Simpan</div>
                    <div class="pc-flow-desc">Model terbaik, hasil otomatis masuk history</div>
                </div>
            </div>
        </div>
    @endif

    @if ($kodeBarang && $selectedItem)

        @php
            $dataEndCarbon = $dataEnd ? \Carbon\Carbon::parse($dataEnd) : null;
            $isBacktest = $tanggalMulai && $dataEndCarbon && \Carbon\Carbon::parse($tanggalMulai)->lte($dataEndCarbon);
        @endphp

        {{-- STEP 2: Pilih rentang tanggal (disembunyikan setelah tanggal terkunci) --}}
        @if (!$datesLocked)
        <div class="pc-card pc-card--clean">
            <div class="sel-head">
                <div class="sel-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>
                </div>
                <div class="sel-main">
                    <div class="sel-label">Item terpilih</div>
                    <div class="sel-name">{{ $selectedItem->nama_barang }}</div>
                </div>
                @if ($dataPoints > 0)
                    <div class="sel-chips">
                        <span class="pc-chip pc-chip--orange">{{ $dataPoints }} hari histori</span>
                        <span class="pc-chip">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            {{ \Carbon\Carbon::parse($dataStart)->format('d M Y') }} – {{ \Carbon\Carbon::parse($dataEnd)->format('d M Y') }}
                        </span>
                    </div>
                @endif
            </div>
            <div class="pc-card-body">
                @if ($dataPoints === 0)
                    <div class="alert alert-warning mb-0">
                        Belum ada data histori "barang keluar" untuk item ini sama sekali. Lengkapi data terlebih dahulu sebelum bisa membuat prediksi.
                    </div>
                @else
                    <form method="GET" action="{{ route('prediksi.create') }}" id="form-pilih-tanggal">
                        <input type="hidden" name="kode_barang" value="{{ $kodeBarang }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                       value="{{ $tanggalMulai }}" required>
                            </div>
                            <div class="col-12 col-md">
                                <label for="tanggal_akhir" class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control"
                                       value="{{ $tanggalAkhir }}" min="{{ $tanggalMulai }}" required>
                            </div>
                            <div class="col-12 col-md-auto">
                                <button type="submit" class="btn btn-orange fw-bold btn-cta">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m3 17 6-6 4 4 8-8"/><path d="M14 7h7v7"/></svg>
                                    Lihat Rekomendasi
                                </button>
                            </div>
                        </div>

                        <ul class="pc-rules">
                            <li><span><strong>Prediksi ke depan:</strong> tanggal mulai maksimal {{ $maxGapDays }} hari setelah data terakhir ({{ \Carbon\Carbon::parse($dataEnd)->format('d M Y') }}).</span></li>
                            <li><span><strong>Syarat data:</strong> minimal {{ $minDataPoints }} hari histori sebelum tanggal mulai.</span></li>
                            <li><span><strong>Mode backtest:</strong> boleh pilih tanggal yang datanya sudah ada, untuk membandingkan prediksi dengan data aktual.</span></li>
                        </ul>
                    </form>

                    @if ($dateError)
                        <div class="alert alert-danger mt-3 mb-0">{{ $dateError }}</div>
                    @elseif ($hasDuplicate)
                        {{-- Notif duplikat hanya muncul di step pilih tanggal --}}
                        <div class="pc-notice pc-notice--warn" style="margin: 16px 0 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></svg>
                            <div>
                                <div class="pc-notice-title">Peramalan ini sudah ada
                                    <a href="{{ route('prediksi.show', $duplicateRunId) }}">Lihat hasilnya</a>
                                    atau ubah tanggal di atas untuk membuat yang baru.
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
        @endif

        @if ($datesLocked)

            <div class="pc-locked">
                <div class="pc-locked-main">
                    <div class="pc-locked-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </div>
                    <div>
                        <div class="pc-locked-label">Rentang prediksi</div>
                        <div class="pc-locked-range">
                            <strong>{{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}</strong>
                            <span class="arrow">→</span>
                            <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</strong>
                            <span class="pc-chip pc-chip--orange">{{ $horizonHari }} hari</span>
                            @if ($isBacktest)
                                <span class="pc-badge-backtest">Mode Backtest</span>
                            @endif
                        </div>
                    </div>
                </div>
                <a href="{{ route('prediksi.create', ['kode_barang' => $kodeBarang]) }}" class="pc-link-btn">Ubah Tanggal</a>
            </div>

            @if (!$feasible)
                <div class="alert alert-warning">
                    Data histori "barang keluar" untuk <strong>{{ $selectedItem->nama_barang }}</strong>
                    SEBELUM tanggal mulai yang dipilih baru <strong>{{ $trainingDataPoints }} hari</strong>.
                    Minimal <strong>{{ $minDataPoints }} hari</strong> data diperlukan agar prediksi bisa dijalankan.
                    Silakan pilih tanggal mulai yang lebih jauh ke depan, pilih item lain, atau lengkapi data terlebih dahulu.
                </div>
            @else

                {{--
                    STEP 3: rekomendasi HANYA berdasarkan RMSE. MAPE dan MAE baru ditampilkan
                    di halaman hasil (show) setelah prediksi disimpan.
                --}}
                @php
                    $maxRmse = collect($evaluations)->max('rmse') ?: 1;
                    $modelDesc = fn($m) => match($m) {
                        'SES'   => 'Simple Exponential Smoothing',
                        'HWES'  => 'Holt-Winters (tren + musiman)',
                        'ARIMA' => 'AutoRegressive Integrated Moving Average',
                        default => '',
                    };
                @endphp
                <div class="pc-card">
                    <div class="pc-card-header">
                        Pilih Model untuk <strong>{{ $selectedItem->nama_barang }}</strong>
                        <div class="text-muted small mt-1">
                            {{ $trainingDataPoints }} hari data historis sebelum {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}, split 80/20
                        </div>
                    </div>

                    <div class="model-list">
                        @foreach ($evaluations as $ev)
                            @php $barWidth = max(8, round(($ev['rmse'] / $maxRmse) * 100)); @endphp
                            <label class="model-option {{ $ev['is_recommended'] ? 'model-option--rec' : '' }}">
                                <input type="radio" name="model_pick" value="{{ $loop->index }}"
                                       form="form-simpan-prediksi"
                                       {{ $ev['is_recommended'] ? 'checked' : '' }} required>
                                <div class="model-option-body">
                                    <span class="model-radio-dot"></span>
                                    <div class="model-info">
                                        <div class="model-name">
                                            {{ $ev['model'] }}
                                            @if ($ev['is_recommended'])
                                                <span class="pc-badge-rec">Rekomendasi</span>
                                            @endif
                                        </div>
                                        <div class="model-desc">{{ $modelDesc($ev['model']) }}</div>
                                        <div class="model-bar"><span style="width: {{ $barWidth }}%;"></span></div>
                                    </div>
                                    <div class="model-rmse">
                                        <div class="model-rmse-label">RMSE</div>
                                        <div class="model-rmse-value">{{ number_format($ev['rmse'], 2, ',', '.') }}</div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="pc-table-foot">
                        Rekomendasi diambil dari RMSE terkecil (semakin pendek garisnya, semakin kecil errornya).
                        Kamu tetap bisa memilih model lain. MAPE dan MAE muncul di halaman hasil setelah prediksi disimpan.
                    </div>
                </div>

                {{-- STEP 4: Simpan prediksi final (tanggal sudah dikunci lewat hidden input) --}}
                <form id="form-simpan-prediksi" method="POST" action="{{ route('prediksi.store') }}"
                      onsubmit="confirmSimpanPrediksi(event)">
                    @csrf
                    <input type="hidden" name="kode_barang" value="{{ $kodeBarang }}">
                    <input type="hidden" name="tanggal_mulai" value="{{ $tanggalMulai }}">
                    <input type="hidden" name="tanggal_akhir" value="{{ $tanggalAkhir }}">

                    @foreach ($evaluations as $i => $ev)
                        <input type="hidden" class="model-name-input" data-index="{{ $i }}" value="{{ $ev['model'] }}">
                        <input type="hidden" class="model-params" data-index="{{ $i }}" value='@json($ev['params'])'>
                    @endforeach
                    <input type="hidden" name="model" id="input-model">
                    <input type="hidden" name="params" id="input-params">

                    {{-- Tombol Aksi di Kanan Bawah --}}
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top form-btn-row">
                        <a href="{{ route('prediksi.create') }}" class="btn btn-outline-secondary px-4 fw-medium">Batal</a>
                        <button type="submit" class="btn btn-orange px-5 fw-bold" id="btn-submit-prediksi">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" class="me-2" style="vertical-align:-2px;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>Simpan Prediksi
                        </button>
                    </div>
                </form>

            @endif
        @endif
    @endif
</div>

{{-- Overlay proses perhitungan sistem --}}
<div id="calc-overlay">
    <div class="calc-box">
        <div class="spinner"></div>
        <div class="calc-phase" id="calc-phase-text">Memulai proses...</div>
        <div class="calc-subtext" id="calc-subtext">Mohon tunggu sebentar</div>
        <div class="calc-progress"><div class="calc-progress-bar" id="calc-progress-bar"></div></div>
    </div>
</div>

<script>
    // Fase saat MEMILIH TANGGAL (GET -> potong data, cek kelayakan, uji 3 model)
    const fasesPilihTanggal = [
        { text: 'Mengambil data histori barang keluar...', sub: 'Menyusun deret waktu harian' },
        { text: 'Memotong data sebelum tanggal mulai...', sub: 'Supaya model tidak mengintip data setelahnya' },
        { text: 'Mengecek kelayakan data...', sub: 'Minimal {{ $minDataPoints ?? 14 }} hari data diperlukan' },
        { text: 'Menguji model SES...', sub: 'Mencari parameter alpha terbaik' },
        { text: 'Menguji model ARIMA...', sub: 'Differencing & estimasi parameter AR' },
        { text: 'Menguji model HWES (Holt-Winters)...', sub: 'Mendeteksi pola musiman mingguan' },
        { text: 'Menghitung RMSE...', sub: 'Menentukan model dengan error terkecil' },
        { text: 'Menyiapkan rekomendasi...', sub: 'Hampir selesai' },
    ];

    // Fase saat SIMPAN PREDIKSI (POST -> forecast final + simpan ke history)
    const fasesSimpan = [
        { text: 'Menghitung forecast final...', sub: 'Menggunakan model yang kamu pilih' },
        { text: 'Menghitung interval kepercayaan...', sub: 'Batas atas & batas bawah prediksi' },
        { text: 'Menyimpan hasil evaluasi model...', sub: 'forecast_model_results' },
        { text: 'Menyimpan hasil prediksi...', sub: 'forecast_values' },
        { text: 'Menyelesaikan & mencatat ke history...', sub: 'Hampir selesai' },
    ];

    function runOverlay(fases, totalDurationMs) {
        const overlay = document.getElementById('calc-overlay');
        const phaseText = document.getElementById('calc-phase-text');
        const subtext = document.getElementById('calc-subtext');
        const progressBar = document.getElementById('calc-progress-bar');

        overlay.style.display = 'flex';

        const stepDuration = totalDurationMs / fases.length;
        let i = 0;

        function showStep() {
            if (i >= fases.length) return;
            phaseText.style.opacity = 0;
            setTimeout(() => {
                phaseText.textContent = fases[i].text;
                subtext.textContent = fases[i].sub;
                phaseText.style.opacity = 1;
                progressBar.style.width = Math.round(((i + 1) / fases.length) * 100) + '%';
            }, 150);
            i++;
            if (i < fases.length) setTimeout(showStep, stepDuration);
        }
        showStep();
    }

    // Data item buat search/autocomplete (nama + kode)
    let allItems = [];
    try {
        allItems = @json($items->map(fn($i) => ['kode' => $i->kode_barang, 'nama' => $i->nama_barang])->values());
    } catch (err) {
        console.error('[item-search] Gagal parse data item:', err);
    }

    const searchInput = document.getElementById('item-search');
    const resultsBox = document.getElementById('item-search-results');
    const kodeBarangInput = document.getElementById('kode_barang');
    const clearBtn = document.getElementById('item-search-clear');

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    function selectItem(item) {
        searchInput.value = `${item.kode} - ${item.nama}`;
        kodeBarangInput.value = item.kode;
        resultsBox.classList.remove('show');
        clearBtn.classList.add('show');
        document.getElementById('form-pilih-item').submit();
    }

    function renderResults(query) {
        const q = query.trim().toLowerCase();

        if (!q) {
            resultsBox.classList.remove('show');
            return;
        }

        if (!allItems.length) {
            resultsBox.innerHTML = '<div class="item-search-empty">Data item kosong / gagal dimuat. Cek console (F12).</div>';
            resultsBox.classList.add('show');
            return;
        }

        const matches = allItems.filter(item =>
            (item.nama || '').toLowerCase().includes(q) || String(item.kode).toLowerCase().includes(q)
        ).slice(0, 8);

        if (matches.length === 0) {
            resultsBox.innerHTML = '<div class="item-search-empty">Tidak ada item yang cocok</div>';
            resultsBox.classList.add('show');
            return;
        }

        resultsBox.innerHTML = matches.map(item => `
            <div class="item-search-result" data-kode="${escapeHtml(item.kode)}">
                <span class="item-kode">${escapeHtml(item.kode)}</span>
                <span class="item-nama">${escapeHtml(item.nama)}</span>
            </div>
        `).join('');

        resultsBox.classList.add('show');

        resultsBox.querySelectorAll('.item-search-result').forEach(el => {
            el.addEventListener('click', () => {
                const item = allItems.find(i => String(i.kode) === String(el.dataset.kode));
                if (item) selectItem(item);
            });
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearBtn.classList.toggle('show', this.value.length > 0);
            kodeBarangInput.value = '';
            renderResults(this.value);
        });

        searchInput.addEventListener('focus', function () {
            if (this.value.trim()) renderResults(this.value);
        });

        searchInput.addEventListener('keydown', function (e) {
            const items = resultsBox.querySelectorAll('.item-search-result');
            if (!items.length || !resultsBox.classList.contains('show')) return;

            let activeIndex = Array.from(items).findIndex(el => el.classList.contains('active'));

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (activeIndex >= 0) items[activeIndex].classList.remove('active');
                activeIndex = (activeIndex + 1) % items.length;
                items[activeIndex].classList.add('active');
                items[activeIndex].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (activeIndex >= 0) items[activeIndex].classList.remove('active');
                activeIndex = (activeIndex - 1 + items.length) % items.length;
                items[activeIndex].classList.add('active');
                items[activeIndex].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (activeIndex >= 0) items[activeIndex].click();
            } else if (e.key === 'Escape') {
                resultsBox.classList.remove('show');
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (resultsBox && !e.target.closest('.item-search-wrapper')) {
            resultsBox.classList.remove('show');
        }
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            kodeBarangInput.value = '';
            clearBtn.classList.remove('show');
            resultsBox.classList.remove('show');
            searchInput.focus();
        });
    }

    // Step 2: submit form pilih tanggal -> overlay (controller yang hitung rekomendasi)
    const formPilihTanggal = document.getElementById('form-pilih-tanggal');
    if (formPilihTanggal) {
        const tanggalMulaiEl = document.getElementById('tanggal_mulai');
        const tanggalAkhirEl = document.getElementById('tanggal_akhir');

        if (tanggalMulaiEl && tanggalAkhirEl) {
            tanggalMulaiEl.addEventListener('change', function () {
                tanggalAkhirEl.min = this.value;
                if (tanggalAkhirEl.value && tanggalAkhirEl.value < this.value) {
                    tanggalAkhirEl.value = this.value;
                }
            });
        }

        formPilihTanggal.addEventListener('submit', function () {
            runOverlay(fasesPilihTanggal, 3000);
        });
    }

    // Pop up detail peringatan data histori sedikit
    function showDataSedikitInfo() {
        const hari = @json($trainingDataPoints ?? null);
        const pesan = 'Data histori sebelum tanggal mulai baru ' + hari + ' hari, di bawah rekomendasi 30 hari. '
            + 'Prediksi tetap bisa dijalankan, tapi akurasinya kurang reliabel, '
            + 'terutama model HWES yang butuh minimal 14 hari untuk mengenali pola mingguan. '
            + 'Semakin banyak data historis, semakin akurat hasilnya.';

        if (typeof Swal === 'undefined') { alert(pesan); return; }

        Swal.fire({
            icon: 'warning',
            title: 'Data histori masih sedikit',
            text: pesan,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#f97316'
        });
    }

    // Konfirmasi simpan pakai SweetAlert2 (sama seperti form Barang Keluar)
    function confirmSimpanPrediksi(event) {
        event.preventDefault();

        const picked = document.querySelector('input[name="model_pick"]:checked');
        if (!picked) {
            Swal.fire({
                icon: 'warning',
                title: 'Model belum dipilih',
                text: 'Silakan pilih salah satu model terlebih dahulu.',
                confirmButtonColor: '#f97316'
            });
            return;
        }

        const index = picked.value;
        document.getElementById('input-model').value =
            document.querySelector(`.model-name-input[data-index="${index}"]`).value;
        document.getElementById('input-params').value =
            document.querySelector(`.model-params[data-index="${index}"]`).value;

        Swal.fire({
            title: 'Konfirmasi Simpan Prediksi',
            text: 'Simpan prediksi dengan model terpilih? Hasil akan otomatis masuk ke history.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f97316',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-save me-1"></i> Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                runOverlay(fasesSimpan, 2500);
                document.getElementById('form-simpan-prediksi').submit();
            }
        });
    }
</script>
@endsection