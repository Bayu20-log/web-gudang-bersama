@extends('layouts.app')
@section('content')

<style>
    /* ===== Gaya disamakan dengan form Prediksi / Barang Keluar ===== */
    .btn-orange { background-color: #f97316; color: #fff; border: none; transition: 0.3s; }
    .btn-orange:hover { background-color: #ea580c; color: #fff; }
    .form-label { font-weight: 500; color: #4b5563; font-size: 0.82rem; margin-bottom: 6px; }
    .readonly-bg { background-color: #e2e8f0 !important; cursor: not-allowed; }

    .pc-back { display: inline-flex; align-items: center; gap: 6px; color: #6b7280; font-size: 0.85rem; text-decoration: none; margin-bottom: 8px; }
    .pc-back:hover { color: #f97316; }

    .pc-card--clean { background: #fff; border: 1px solid #eef0f3; border-radius: 14px; box-shadow: 0 4px 16px rgba(17,24,39,0.04); margin-bottom: 1.25rem; overflow: hidden; }
    .pc-card--clean .pc-card-body { padding: 20px 22px; }
    .pc-card--clean .form-control, .pc-card--clean .form-select, .pc-card--clean .input-group-text {
        min-height: 44px; border-radius: 10px; border: 1.5px solid #e5e7eb;
    }
    .pc-card--clean .form-control:focus, .pc-card--clean .form-select:focus {
        border-color: #f97316; box-shadow: 0 0 0 0.2rem rgba(249,115,22,0.15);
    }
    .pc-card--clean .input-group > .form-control { border-top-left-radius: 0; border-bottom-left-radius: 0; }
    .pc-card--clean .input-group > .input-group-text:first-child { border-top-right-radius: 0; border-bottom-right-radius: 0; }
    .pc-card--clean .input-group > .form-control:not(:last-child) { border-top-right-radius: 0; border-bottom-right-radius: 0; }
    .pc-card--clean .input-group > .input-group-text:last-child { border-top-left-radius: 0; border-bottom-left-radius: 0; }
    .input-group-text { background: #f9fafb; color: #6b7280; font-size: 0.85rem; font-weight: 600; }

    /* Banner asal prediksi */
    .sel-head { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; padding: 18px 22px; }
    .sel-icon { width: 42px; height: 42px; border-radius: 12px; background: #fff7ed; color: #f97316; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sel-main { flex: 1; min-width: 160px; }
    .sel-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; font-weight: 600; }
    .sel-name { font-size: 1.05rem; font-weight: 700; color: #1f2937; line-height: 1.3; }
    .sel-chips { display: flex; gap: 8px; flex-wrap: wrap; }
    .pc-chip { display: inline-flex; align-items: center; background: #f3f4f6; color: #4b5563; font-size: 0.75rem; font-weight: 600; padding: 4px 10px; border-radius: 999px; white-space: nowrap; }
    .pc-chip--orange { background: #fff7ed; color: #c2410c; }

    /* Tanggal terkunci */
    .lock-wrap { position: relative; }
    .lock-wrap input { padding-right: 40px; }
    .lock-wrap svg { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; }
    .pc-hint { font-size: 0.78rem; color: #6b7280; margin-top: 6px; line-height: 1.4; }

    /* Total harga */
    .total-readonly { font-weight: 800; color: #c2410c; background: #fff7ed !important; border-color: #fed7aa !important; cursor: default; }

    @media (max-width: 767.98px) {
        h3.page-title { font-size: 1.35rem; }
        .form-control, .form-select { font-size: 16px; }
        .pc-card--clean .pc-card-body { padding: 16px; }
        .sel-head { padding: 14px 16px; }
        .form-btn-row { flex-direction: column-reverse; }
        .form-btn-row .btn { width: 100%; padding-top: 0.6rem; padding-bottom: 0.6rem; }
    }
</style>

<div class="container mt-2 mb-5">
    <a href="{{ route('purchase-order.index') }}" class="pc-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Kembali ke Daftar PO
    </a>
    <h3 class="fw-bold mb-4 page-title" style="color: #374151;">Buat Purchase Order</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- Banner: PO ini berasal dari hasil prediksi --}}
    @if ($run)
        <div class="pc-card--clean">
            <div class="sel-head">
                <div class="sel-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m3 17 6-6 4 4 8-8"/><path d="M14 7h7v7"/></svg>
                </div>
                <div class="sel-main">
                    <div class="sel-label">Dari hasil prediksi</div>
                    <div class="sel-name">{{ $run->item->nama_barang }}</div>
                </div>
                <div class="sel-chips">
                    <span class="pc-chip pc-chip--orange">Model {{ $run->selected_model }}</span>
                    <span class="pc-chip">{{ $run->horizon }} hari</span>
                    <span class="pc-chip">Prediksi {{ number_format($totalPrediksi, 0, ',', '.') }} {{ \App\Models\PurchaseOrder::satuanOf($item) }}</span>
                </div>
            </div>
        </div>
    @endif

    <form id="form-po" method="POST" action="{{ route('purchase-order.store') }}" onsubmit="confirmSimpanPO(event)">
        @csrf
        <input type="hidden" name="prediksi_id" value="{{ request('prediksi_id') }}">

        <div class="pc-card--clean">
            <div class="pc-card-body">
                <div class="row g-3">

                    {{-- Item --}}
                    <div class="col-12 col-md-6">
                        <label for="item" class="form-label">Item <span class="text-danger">*</span></label>
                        <input type="text" id="item" class="form-control readonly-bg" readonly
                               value="{{ $item->kode_barang }} - {{ $item->nama_barang }}">
                        <input type="hidden" name="kode_barang" value="{{ $item->kode_barang }}">
                    </div>

                    {{-- Pemasok --}}
                    <div class="col-12 col-md-6">
                        <label for="pemasok" class="form-label">Pemasok <span class="text-danger">*</span></label>
                        @if (!empty($pemasokList))
                            {{-- Dari Master Data Pemasok, supaya namanya sama persis dengan form Barang Masuk --}}
                            <select name="pemasok" id="pemasok" class="form-select" required>
                                <option value="">-- Pilih Pemasok --</option>
                                @foreach ($pemasokList as $nama)
                                    <option value="{{ $nama }}" {{ old('pemasok') === $nama ? 'selected' : '' }}>{{ $nama }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" name="pemasok" id="pemasok" class="form-control" maxlength="150"
                                   placeholder="Nama pemasok" value="{{ old('pemasok') }}" required>
                        @endif
                    </div>

                    {{-- Jumlah --}}
                    <div class="col-12 col-md-3">
                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="text" name="jumlah" id="jumlah" class="form-control" inputmode="numeric" autocomplete="off"
                               pattern="[1-9][0-9]*" title="Isi dengan angka bulat lebih dari 0"
                               value="{{ old('jumlah', $prefill['jumlah']) }}" required>
                        @if ($prefill['jumlah'])
                            <div class="pc-hint">Sama dengan total hasil prediksi (dibulatkan ke atas). Boleh disesuaikan.</div>
                        @else
                            <div class="pc-hint" style="color:#b45309;">Total prediksi tidak terbaca, isi jumlah manual.</div>
                        @endif
                    </div>

                    {{-- Satuan (dari data item, tidak bisa diubah) --}}
                    <div class="col-12 col-md-3">
                        <label for="satuan" class="form-label">Satuan</label>
                        <input type="text" id="satuan" class="form-control readonly-bg" readonly tabindex="-1"
                               value="{{ \App\Models\PurchaseOrder::satuanOf($item) }}">
                        <div class="pc-hint">Mengikuti satuan item.</div>
                    </div>

                    {{-- Harga beli --}}
                    <div class="col-12 col-md-3">
                        <label for="harga_beli" class="form-label">Harga Beli (per satuan) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" name="harga_beli" id="harga_beli" class="form-control" inputmode="numeric" autocomplete="off"
                                   pattern="[1-9][0-9]*" title="Isi dengan angka bulat lebih dari 0"
                                   value="{{ old('harga_beli') }}" required>
                        </div>
                    </div>

                    {{-- Total harga (otomatis) --}}
                    <div class="col-12 col-md-3">
                        <label for="total_harga" class="form-label">Total Harga</label>
                        <input type="text" id="total_harga" class="form-control total-readonly" value="Rp 0" readonly tabindex="-1">
                        <div class="pc-hint">Jumlah × harga beli, dihitung otomatis.</div>
                    </div>

                    {{-- Tanggal pemesanan (terkunci) --}}
                    <div class="col-12 col-md-6">
                        <label for="tanggal_pemesanan" class="form-label">Tanggal Pemesanan</label>
                        <div class="lock-wrap">
                            <input type="text" id="tanggal_pemesanan" class="form-control readonly-bg" readonly tabindex="-1"
                                   value="{{ $tanggalPemesanan->format('d M Y') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                        </div>
                        <div class="pc-hint">Terisi otomatis saat PO dibuat, tidak bisa diubah.</div>
                    </div>

                    {{-- Catatan --}}
                    <div class="col-12">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea name="catatan" id="catatan" class="form-control" rows="3" maxlength="500"
                                  placeholder="Opsional">{{ old('catatan', $prefill['catatan']) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol aksi kanan bawah --}}
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top form-btn-row">
            <a href="{{ route('purchase-order.index') }}" class="btn btn-outline-secondary px-4 fw-medium">Batal</a>
            <button type="submit" class="btn btn-orange px-5 fw-bold">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" class="me-2" style="vertical-align:-2px;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>Simpan PO
            </button>
        </div>
    </form>
</div>

<script>
    const jumlahEl = document.getElementById('jumlah');
    const hargaEl  = document.getElementById('harga_beli');
    const totalEl  = document.getElementById('total_harga');

    function hitungTotal() {
        const total = (parseInt(jumlahEl.value, 10) || 0) * (parseInt(hargaEl.value, 10) || 0);
        totalEl.value = 'Rp ' + total.toLocaleString('id-ID', { maximumFractionDigits: 0 });
    }

    // Jumlah dan harga beli: hanya angka bulat di atas 0 (tanpa minus, titik, koma, atau nol di depan)
    [jumlahEl, hargaEl].forEach(function (el) {
        el.addEventListener('keydown', function (e) {
            if (['-', '+', '.', ',', 'e', 'E'].includes(e.key)) e.preventDefault();
        });
        el.addEventListener('input', function () {
            el.value = el.value.replace(/\D/g, '').replace(/^0+/, '');
            hitungTotal();
        });
    });
    jumlahEl.value = jumlahEl.value.replace(/\D/g, '').replace(/^0+/, '');
    hitungTotal();

    // Konfirmasi simpan pakai SweetAlert2 (sama seperti form lainnya)
    function confirmSimpanPO(event) {
        event.preventDefault();
        const form = document.getElementById('form-po');
        if (!form.reportValidity()) return;

        Swal.fire({
            title: 'Konfirmasi Simpan PO',
            text: 'Simpan purchase order ini? Tanggal pemesanan tidak bisa diubah setelah disimpan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f97316',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => { if (result.isConfirmed) form.submit(); });
    }
</script>
@endsection