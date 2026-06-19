<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        // Mengambil order terbaru
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create() {
        // Mengambil produk yang stoknya masih ada untuk dipilih di form
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('products'));
    }

    public function store(Request $request) {
    // Validasi input dari form create order
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'shipping_address' => 'required|string',
            'product_id'       => 'required|exists:products,id',
            'qty'              => 'required|integer|min:1', // Ini nama input dari HTML form kamu
        ]);

        $product = Product::findOrFail($request->product_id);

        // Validasi kecukupan stok di gudang
        if ($product->stock < $request->qty) {
            return back()->withErrors(['qty' => 'Stok tidak mencukupi! Stok saat ini: ' . $product->stock]);
        }

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);

        // 1. Simpan data umum ke tabel 'orders'
        $order = Order::create([
            'invoice_number'   => $invoiceNumber,
            'customer_name'    => $request->customer_name,
            'shipping_address' => $request->shipping_address,
            'status'           => 'pending',
            'user_id'          => auth()->id(),
        ]);

        // 2. Simpan detail barang ke tabel 'order_items' (Disesuaikan dengan kolom 'quantity')
        $order->orderItems()->create([
            'product_id' => $product->id,
            'quantity'   => $request->qty, // Memetakan input 'qty' ke kolom database 'quantity'
        ]);

        // 3. Potong stok produk di gudang
        $product->decrement('stock', $request->qty);

        // --- OTOMATISASI MUTASI STOK (READ-ONLY LOG) ---
        \App\Models\StockMutation::create([
            'product_id'  => $product->id,
            'supplier_id' => null, // Penjualan tidak melibatkan supplier masuk
            'quantity'    => -$request->qty, // Menggunakan tanda MINUS (-) karena barang keluar
            'notes'       => 'Pengurangan otomatis dari penjualan. No. Invoice: ' . $invoiceNumber,
            'user_id'     => auth()->id(), // Admin yang melayani orderan
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan baru berhasil dibuat dengan nomor ' . $invoiceNumber);

    }

    // FUNGSI UTAMA PENGGANTI EDIT/DELETE
    public function updateStatus(Request $request, Order $order) {
        $request->validate([
            'status' => 'required|in:pending,shipped,cancelled'
        ]);

        // Jika status diubah ke Cancelled, idealnya stok produk dikembalikan (increment)
        // Tapi kita fokus ke update statusnya dulu:
        $order->update([
            'status' => $request->status
        ]);

        return redirect()->route('orders.index')->with('success', 'Status pesanan ' . $order->invoice_number . ' berhasil diubah menjadi ' . strtoupper($request->status));
    }
}
