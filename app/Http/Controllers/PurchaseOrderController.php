<?php

namespace App\Http\Controllers;

use App\Models\ForecastRun;
use App\Models\Item;
use App\Models\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    /** Dashboard PO: kode PO, item, jumlah, satuan, PDF, realisasi ke BM */
    public function index(Request $request)
    {
        // Sinkronkan status dulu: PO yang barangnya sudah dimasukkan ke Barang Masuk jadi "sudah masuk BM"
        PurchaseOrder::where('status', 'dipesan')->get()->each->syncRealisasi();

        $query = PurchaseOrder::with('item')
            ->orderByDesc('tanggal_pemesanan')
            ->orderByDesc('id');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('kode_po', 'like', "%{$q}%")
                  ->orWhereHas('item', fn ($i) => $i->where('nama_barang', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->paginate(10)->withQueryString();

        return view('purchase-order.index', compact('data'));
    }

    /**
     * Form buat PO. PO hanya bisa dibuat dari hasil forecast (?prediksi_id=).
     * Item dan jumlah diambil dari data prediksi di database.
     */
    public function create(Request $request)
    {
        if (!$request->filled('prediksi_id')) {
            return redirect()->route('prediksi.index')
                ->with('error', 'Purchase order dibuat dari hasil prediksi. Pilih prediksi lalu klik "Buat Purchase Order".');
        }

        $run = ForecastRun::with(['item', 'selectedResult'])->find($request->prediksi_id);
        $item = $run?->item;

        if (!$item) {
            return redirect()->route('prediksi.index')
                ->with('error', 'Item dari prediksi tidak ditemukan, PO tidak bisa dibuat.');
        }

        // Jumlah = total hasil forecast, sama dengan angka di halaman detail prediksi
        $totalPrediksi = $this->totalPrediksi($run);

        $prefill = [
            'jumlah'  => $totalPrediksi > 0 ? $totalPrediksi : null,
            'catatan' => $request->query('catatan'),
        ];

        $tanggalPemesanan = now();

        $pemasokList = PurchaseOrder::pemasokOptions();

        return view('purchase-order.create', compact('run', 'item', 'prefill', 'tanggalPemesanan', 'pemasokList', 'totalPrediksi'));
    }

    /**
     * Total forecast dari model yang terpilih, dibulatkan ke atas.
     * Jalur data: forecast_runs -> forecast_model_results -> forecast_values.
     */
    private function totalPrediksi(ForecastRun $run): int
    {
        $hasil = $run->selectedResult;

        if (!$hasil) {
            return 0;
        }

        return (int) ceil((float) $hasil->values()->sum('predicted_requirement'));
    }

    /** Simpan PO baru */
    public function store(Request $request)
    {
        $data = $request->validate([
            'prediksi_id' => 'required|integer',
            'kode_barang' => 'required|string',
            'pemasok'     => 'required|string|max:150',
            'jumlah'      => 'required|integer|min:1',
            'harga_beli'  => 'required|integer|min:1',
            'catatan'     => 'nullable|string|max:500',
        ], [
            'jumlah.required'     => 'Jumlah wajib diisi.',
            'jumlah.integer'      => 'Jumlah harus berupa angka bulat.',
            'jumlah.min'          => 'Jumlah harus lebih dari 0.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.integer'  => 'Harga beli harus berupa angka bulat.',
            'harga_beli.min'      => 'Harga beli harus lebih dari 0.',
        ]);

        Item::where('kode_barang', $data['kode_barang'])->firstOrFail();

        $po = DB::transaction(function () use ($data) {
            $prefix = 'PO-' . now()->format('Ym') . '-';
            $last = PurchaseOrder::where('kode_po', 'like', $prefix . '%')
                ->lockForUpdate()->orderByDesc('kode_po')->value('kode_po');
            $next = $last ? ((int) substr($last, -4)) + 1 : 1;

            return PurchaseOrder::create([
                'kode_po'           => $prefix . str_pad($next, 4, '0', STR_PAD_LEFT),
                'prediksi_id'       => $data['prediksi_id'],
                'kode_barang'       => $data['kode_barang'],
                'pemasok'           => $data['pemasok'],
                'jumlah'            => $data['jumlah'],
                'harga_beli'        => $data['harga_beli'],
                'total_harga'       => $data['jumlah'] * $data['harga_beli'], // dihitung ulang di server
                'tanggal_pemesanan' => now()->toDateString(),                 // input dari form diabaikan
                'catatan'           => $data['catatan'] ?? null,
                'status'            => 'dipesan',
            ]);
        });

        return redirect()->route('purchase-order.index')
            ->with('success', 'PO ' . $po->kode_po . ' berhasil dibuat.');
    }

    /**
     * Klik "Realisasikan": cek dulu PO belum direalisasikan, lalu buka form Barang Masuk
     * yang sudah terisi (item, jumlah, pemasok, harga beli, catatan) dari PO.
     */
    public function realisasi(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('item');

        if ($purchaseOrder->syncRealisasi()) {
            return redirect()->route('purchase-order.show', $purchaseOrder->id)
                ->with('error', 'PO ' . $purchaseOrder->kode_po . ' sudah direalisasikan ke Barang Masuk.');
        }

        return redirect()->route('barang-masuk.create', [
            'kode_barang' => $purchaseOrder->kode_barang,
            'jumlah'      => $purchaseOrder->jumlah,
            'pemasok'     => $purchaseOrder->pemasok,
            'harga_beli'  => $purchaseOrder->harga_beli,
            'catatan'     => 'Realisasi PO ' . $purchaseOrder->kode_po,
            'po_kode'     => $purchaseOrder->kode_po,
        ]);
    }

    /** Detail PO */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->syncRealisasi();
        $purchaseOrder->load('item');

        return view('purchase-order.show', ['po' => $purchaseOrder]);
    }

    /** Export PDF PO */
    public function pdf(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->syncRealisasi();
        $purchaseOrder->load('item');

        $pdf = Pdf::loadView('purchase-order.pdf', [
            'po'           => $purchaseOrder,
            'username'     => Auth::check() ? Auth::user()->name : '-',
            'tanggalCetak' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream($purchaseOrder->kode_po . '.pdf');
    }
}