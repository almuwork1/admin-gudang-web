<?php

namespace App\Http\Controllers;

use App\Models\PackageReturn;
use App\Models\Order;
use Illuminate\Http\Request;

class PackageReturnController extends Controller
{
    public function index() {
        // Mengambil riwayat retur beserta relasi order dan admin yang memproses
        $returns = PackageReturn::with(['order', 'user'])->latest()->get();
        return view('package_returns.index', compact('returns'));
    }

    public function create() {
        // Hanya mengambil order (shipped/cancelled) yang BELUM PERNAH dicatat retur
        $orders = Order::whereIn('status', ['shipped', 'cancelled'])
                    ->doesntHave('packageReturn')
                    ->get();

        return view('package_returns.create', compact('orders'));
    }

    public function store(Request $request) {
        $request->validate([
            'order_id'        => 'required|exists:orders,id',
            'tracking_number' => 'required|string|max:255',
            'reason'          => 'required|string',
            'item_condition'  => 'required|in:good,damaged',
            'action_taken'    => 'required|in:restocked,rejected',
        ]);

        // --- KUNCI KEAMANAN BARU ---
        // Cek apakah order_id ini sudah punya catatan di tabel package_returns
        $sudahRetur = PackageReturn::where('order_id', $request->order_id)->exists();

        if ($sudahRetur) {
            // Jika sudah ada, langsung lempar kembali ke halaman form dengan pesan error
            return back()->withErrors(['order_id' => 'Gagal! Nomor Invoice ini sudah pernah dicatat retur sebelumnya dan tidak bisa diretur kembali.']);
        }
        // ----------------------------

        // 1. Simpan data laporan retur paket (Hanya akan jalan jika lolos cek di atas)
        $packageReturn = PackageReturn::create([
            'order_id'        => $request->order_id,
            'tracking_number' => $request->tracking_number,
            'reason'          => $request->reason,
            'item_condition'  => $request->item_condition,
            'action_taken'    => $request->action_taken,
            'user_id'         => auth()->id(),
        ]);

        // ... (Kode validasi dan simpan $packageReturn yang kemarin)

        // 2. Logika Otomatisasi Restock Stok Gudang
        if ($request->action_taken === 'restocked') {
            $order = Order::with('orderItems')->findOrFail($request->order_id);

            foreach ($order->orderItems as $item) {
                $product = \App\Models\Product::find($item->product_id);

                if ($product) {
                    // Tambahkan kembali stok produk
                    $product->increment('stock', $item->quantity);

                    // --- TAMBAHKAN OTOMATISASI MUTASI DI SINI ---
                    \App\Models\StockMutation::create([
                        'product_id'  => $product->id,
                        'supplier_id' => null,
                        'quantity'    => $item->quantity, // Nilai POSITIF (+) karena barang masuk laci jualan lagi
                        'notes'       => 'Penambahan otomatis dari retur paket. No. Invoice: ' . $order->invoice_number,
                        'user_id'     => auth()->id(), // Admin yang melakukan unboxing retur
                    ]);
                }
            }
        }

        return redirect()->route('package-returns.index')->with('success', 'Data retur paket berhasil dicatat dan stok otomatis diperbarui!');
    }
}
