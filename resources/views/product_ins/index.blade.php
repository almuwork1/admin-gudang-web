<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Transaksi Barang Masuk (Product In)</h2>
                <p class="text-sm text-gray-500 mt-1">Daftar pasokan barang mentah/stok baru yang dibeli dari Supplier.</p>
            </div>
            <a href="{{ route('product-ins.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Pasok Barang Baru
            </a>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">Tanggal Masuk</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Supplier Penyuplai</th>
                        <th class="p-4 text-center">Jumlah Masuk</th>
                        <th class="p-4">Catatan Nota</th>
                        <th class="p-4">Penerima Gudang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productIns as $pin)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="p-4 text-gray-600">{{ $pin->created_at->format('d M Y, H:i') }}</td>
                        <td class="p-4 font-bold text-gray-900">{{ $pin->product->product_name }}</td>
                        <td class="p-4 font-medium text-gray-700">{{ $pin->supplier->supplier_name }}</td>
                        <td class="p-4 text-center">
                            <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded-full border border-green-300">
                                +{{ $pin->quantity }}
                            </span>
                        </td>
                        <td class="p-4 italic text-gray-500">{{ $pin->notes ?? 'Tidak ada catatan' }}</td>
                        <td class="p-4 text-sm text-gray-600">{{ $pin->user->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-400">Belum ada riwayat pasokan dari supplier.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
