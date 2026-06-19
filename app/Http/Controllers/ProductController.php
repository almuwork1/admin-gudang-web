<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        // Mengambil semua produk dengan relasi kategorinya
        $products = Product::with('category')->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create() {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request) {
        // 1. Validasi input tanpa mengikutsertakan kolom 'stock'
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'sku'          => 'required|unique:products,sku',
            'product_name' => 'required|string|max:255',
            'brand'        => 'nullable|string|max:255',
            'size'         => 'nullable|string|max:50',
            'unit'         => 'required|string|max:50',
            'price'        => 'required|integer|min:0',
        ]);

        // 2. Simpan produk baru dengan memaksa stok awalnya bernilai 0
        Product::create([
            'category_id'  => $request->category_id,
            'sku'          => $request->sku,
            'product_name' => $request->product_name,
            'brand'        => $request->brand,
            'size'         => $request->size,
            'unit'         => $request->unit,
            'price'        => $request->price,
            'stock'        => 0, // Kunci utama: Produk baru lahir fisiknya masih kosong
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan dengan stok awal 0!');
    }

    public function edit(Product $product) {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product) {
        // 1. Validasi input untuk edit data master (Hapus aturan validasi untuk 'stock')
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'sku'          => 'required|unique:products,sku,' . $product->id,
            'product_name' => 'required|string|max:255',
            'brand'        => 'nullable|string|max:255',
            'size'         => 'nullable|string|max:50',
            'unit'         => 'required|string|max:50',
            'price'        => 'required|integer|min:0',
        ]);

        // 2. Update identitas produk saja. Jangan masukkan kolom 'stock' di sini
        // agar tidak bisa dimanipulasi dari form edit.
        $product->update([
            'category_id'  => $request->category_id,
            'sku'          => $request->sku,
            'product_name' => $request->product_name,
            'brand'        => $request->brand,
            'size'         => $request->size,
            'unit'         => $request->unit,
            'price'        => $request->price,
        ]);

        return redirect()->route('products.index')->with('success', 'Identitas produk berhasil diupdate!');
    }

    public function destroy(Product $product) {
        $product->delete(); // Sekarang ini otomatis menjadi Soft Delete!
        return redirect()->route('products.index')->with('success', 'Produk berhasil dinonaktifkan!');
    }
}
