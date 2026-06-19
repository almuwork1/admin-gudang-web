<x-app-layout>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Form Penerimaan Barang Masuk (Supplier)</h2>

            <form action="{{ route('product-ins.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pilih Supplier Penyuplai</label>
                    <select name="supplier_id" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Vendor / Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pilih Produk yang Masuk</label>
                    <select name="product_id" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }} (Stok Sekarang: {{ $product->stock }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Jumlah Barang Masuk (Quantity)</label>
                    <input type="number" name="quantity" min="1" value="1" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Keterangan / Nomor Nota Pengiriman</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Nota #PO-9982. Barang sudah dicocokkan dengan surat jalan." required></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('product-ins.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Verifikasi Barang Masuk</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
