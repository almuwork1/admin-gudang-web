<x-app-layout>
    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Edit Produk</h2>

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category_id" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">SKU (Stock Keeping Unit)</label>
                        <input type="text" name="sku" value="{{ $product->sku }}" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                        <input type="text" name="product_name" value="{{ $product->product_name }}" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Brand / Merek (Opsional)</label>
                        <input type="text" name="brand" value="{{ $product->brand }}" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Size / Ukuran (Opsional)</label>
                        <input type="text" name="size" value="{{ $product->size }}" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Unit Satuan</label>
                        <input type="text" name="unit" value="{{ $product->unit }}" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ $product->price }}" min="0" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('products.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Produk</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
