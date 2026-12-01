<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Purchase Order - {{ $po->kode_po }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 10pt; color: #000; }

        /* --- KOP SURAT (sama dengan laporan prediksi) --- */
        .kop-surat-container { width: 100%; padding-bottom: 6px; }
        .kop-surat-wrapper { border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo { width: 15%; text-align: left; vertical-align: middle; }
        .kop-logo img { width: 80px; height: 80px; object-fit: cover; border-radius: 50%; }
        .kop-text { width: 70%; text-align: center; vertical-align: middle; }
        .kop-text h1 { margin: 0; font-size: 26pt; color: #f97316; letter-spacing: 1px; font-weight: bold; text-transform: uppercase; }
        .kop-text h3 { margin: 3px 0; font-size: 12pt; color: #000; font-weight: bold; text-transform: uppercase; }
        .kop-text p { margin: 2px 0; color: #000; font-size: 10pt; }
        .kop-spacer { width: 15%; }

        h2 { text-align: center; font-size: 14pt; margin-bottom: 5px; color: #000; text-transform: uppercase; font-weight: bold; }
        .periode { text-align: center; margin-top: 0; margin-bottom: 20px; font-size: 10pt; color: #000; }

        .section-title { font-size: 10pt; font-weight: bold; text-transform: uppercase; margin: 0 0 6px; }

        .table-data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-data th, .table-data td { border: 1px solid #000; padding: 8px 5px; text-align: center; }
        .table-data th { background-color: #fff; color: #000; text-transform: uppercase; font-size: 9pt; font-weight: bold; }
        .table-data .text-left { text-align: left; padding-left: 10px; }
        .table-data .text-right { text-align: right; padding-right: 10px; }

        .filters { font-size: 9pt; background-color: #fff; padding: 12px; border: 1px solid #000; color: #000; line-height: 1.6; text-align: justify; }
        .ttd { width: 100%; margin-top: 30px; border-collapse: collapse; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; font-size: 10pt; }
        .ttd .garis { margin-top: 60px; border-top: 1px solid #000; width: 60%; margin-left: auto; margin-right: auto; padding-top: 4px; }
        .footer { text-align: right; margin-top: 30px; font-size: 9pt; font-style: italic; color: #000; }
    </style>
</head>
<body>

    @php
        $rp = fn($v) => 'Rp ' . number_format($v, 0, ',', '.');
    @endphp

    <!-- KOP SURAT -->
    <div class="kop-surat-wrapper">
        <div class="kop-surat-container">
            <table class="kop-table">
                <tr>
                    <td class="kop-logo">
                        @if(Auth::check() && Auth::user()->photo)
                            <img src="{{ public_path(Auth::user()->photo) }}" alt="Foto Profil">
                        @else
                            <img src="{{ public_path('images/logo_or.png') }}" alt="Logo Default">
                        @endif
                    </td>
                    <td class="kop-text">
                        <h1>{{ Auth::check() ? strtoupper(Auth::user()->nama_toko) : 'NAMA TOKO' }}</h1>
                        <h3>Sistem Informasi Manajemen Gudang & Logistik Terpadu</h3>
                        <p>{{ Auth::check() ? Auth::user()->alamat_toko : 'Alamat Toko Belum Diatur' }}</p>
                        <p>
                            Email: {{ Auth::check() ? Auth::user()->email : '-' }} |
                            Telp: {{ (Auth::check() && Auth::user()->phone) ? Auth::user()->phone : '-' }}
                        </p>
                    </td>
                    <td class="kop-spacer"></td>
                </tr>
            </table>
        </div>
    </div>
    <!-- END KOP SURAT -->

    <h2>Purchase Order</h2>
    <p class="periode">No. PO: <strong>{{ $po->kode_po }}</strong></p>

    {{-- ================= 1. INFORMASI PO ================= --}}
    <p class="section-title">1. Informasi Pemesanan</p>
    <table class="table-data">
        <tbody>
            <tr>
                <th class="text-left" style="width: 30%;">Kode PO</th>
                <td class="text-left"><strong>{{ $po->kode_po }}</strong></td>
            </tr>
            <tr>
                <th class="text-left">Tanggal Pemesanan</th>
                <td class="text-left">{{ $po->tanggal_pemesanan->format('d M Y') }}</td>
            </tr>
            <tr>
                <th class="text-left">Pemasok</th>
                <td class="text-left">{{ $po->pemasok }}</td>
            </tr>
            <tr>
                <th class="text-left">Status</th>
                <td class="text-left">
                    {{ $po->sudah_realisasi ? 'Sudah masuk Barang Masuk' . ($po->direalisasi_at ? ' (' . $po->direalisasi_at->format('d M Y') . ')' : '') : 'Menunggu barang sampai' }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- ================= 2. RINCIAN PESANAN ================= --}}
    <p class="section-title">2. Rincian Pesanan</p>
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 32%;">Item</th>
                <th style="width: 12%;">Jumlah</th>
                <th style="width: 12%;">Satuan</th>
                <th style="width: 20%;">Harga Beli</th>
                <th style="width: 24%;">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-left"><strong>{{ $po->item->kode_barang ?? '-' }} - {{ $po->item->nama_barang ?? '-' }}</strong></td>
                <td>{{ number_format($po->jumlah, 0, ',', '.') }}</td>
                <td>{{ $po->satuan }}</td>
                <td class="text-right">{{ $rp($po->harga_beli) }}</td>
                <td class="text-right" style="font-weight: bold;">{{ $rp($po->total_harga) }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-right" style="font-weight: bold; text-transform: uppercase;">Total Pesanan</td>
                <td class="text-right" style="font-weight: bold; font-size: 11pt;">{{ $rp($po->total_harga) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- ================= CATATAN ================= --}}
    <div class="filters">
        <strong>Catatan:</strong><br>
        {{ $po->catatan ?: '-' }}
    </div>

    {{-- ================= TANDA TANGAN ================= --}}
    <table class="ttd">
        <tr>
            <td>Dibuat oleh,<div class="garis">{{ $username }}</div></td>
            <td>Pemasok,<div class="garis">{{ $po->pemasok }}</div></td>
        </tr>
    </table>

    <div class="footer">
        Dicetak oleh <strong>{{ $username }}</strong> pada <strong>{{ $tanggalCetak }}</strong>
    </div>

</body>
</html>