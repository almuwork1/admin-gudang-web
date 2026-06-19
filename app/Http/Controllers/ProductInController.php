<?php

namespace App\Http\Controllers;

use App\Models\StockMutation;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductInController extends Controller
{
    public function index()
    {
        // Menampilkan riwayat mutasi yang HANYA berasal dari supplier (Barang Masuk)
        $productIns = StockMutation::where('quantity', '>', 0)
                            ->whereNotNull('supplier_id')
                            ->with(['product', 'supplier', 'user'])
                            ->latest()
                            ->get();

        return view('product_ins.index', compact('productIns'));
    }

    public function create()
    {
        // Mengambil data untuk pilihan dropdown di form
        $products = Product::all();
        $suppliers = Supplier::all();

        return view('product_ins.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'  => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity'    => 'required|integer|min:1',
            'notes'       => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        // 1. Catat ke tabel stock_mutations (Supplier ID resmi terpakai di sini)
        StockMutation::create([
            'product_id'  => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'quantity'    => $request->quantity, // Angka positif (+) karena barang masuk
            'notes'       => 'Pemasokan Supplier: ' . $request->notes,
            'user_id'     => auth()->id(), // Admin yang menerima barang di gudang
        ]);

        // 2. Tambah stok utama di tabel products secara otomatis
        $product->increment('stock', $request->quantity);

        return redirect()->route('product-ins.index')->with('success', 'Stok berhasil ditambahkan dari Supplier!');
    }
}
