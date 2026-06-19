<x-app-layout>
    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Tambah Produk Baru</h2>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category_id" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">SKU (Stock Keeping Unit)</label>
                        <input type="text" name="sku" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: AYM-SNK-BLK-40" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                        <input type="text" name="product_name" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Brand / Merek (Opsional)</label>
                        <input type="text" name="brand" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Size / Ukuran (Opsional)</label>
                        <input type="text" name="size" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 40, L, atau 100ml">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Unit Satuan</label>
                        <input type="text" name="unit" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Pcs, Pasang, Botol" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                        <input type="number" name="price" min="0" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('products.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded">Batal</a>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
