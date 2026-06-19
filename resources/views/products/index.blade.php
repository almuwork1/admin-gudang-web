<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Katalog Produk & Stok</h2>
            <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Produk
            </a>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">SKU</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Brand</th>
                        <th class="p-4 text-center">Size</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4 text-center">Stok Fisik</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="p-4 font-medium text-gray-900">{{ $p->sku }}</td>
                        <td class="p-4 font-semibold text-gray-800">{{ $p->product_name }}</td>
                        <td class="p-4">{{ $p->brand ?? '-' }}</td>
                        <td class="p-4 text-center">{{ $p->size ?? '-' }}</td>
                        <td class="p-4">
                            <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-300">
                                {{ $p->category->category_name }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="font-bold {{ $p->stock < 10 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $p->stock }} {{ $p->unit }}
                            </span>
                        </td>
                        <td class="p-4">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td class="p-4 text-center whitespace-nowrap">
                            <a href="{{ route('products.edit', $p->id) }}" class="text-yellow-600 hover:text-yellow-800 font-medium mr-3">Edit</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-4 text-center text-gray-400">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
