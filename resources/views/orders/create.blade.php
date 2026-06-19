<x-app-layout>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Buat Pesanan Keluar</h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama Pelanggan / Toko</label>
                    <input type="text" name="customer_name" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nama pembeli" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pilih Produk</label>
                    <select name="product_id" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Barang di Gudang --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->product_name }} (Stok: {{ $product->stock }} {{ $product->unit }}) - Rp {{ number_format($product->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Jumlah Keluar (Qty)</label>
                    <input type="number" name="qty" min="1" value="1" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                </div>


                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Alamat Pengiriman (Shipping Address)</label>
                    <textarea name="shipping_address" rows="3" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan alamat lengkap pengiriman" required></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('orders.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Proses Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
