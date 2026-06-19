<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-800">Riwayat Mutasi Stok Gudang (Audit Log)</h2>
            <p class="text-sm text-gray-500 mt-1">Seluruh data di bawah ini tercatat otomatis oleh sistem dan tidak dapat diubah/dihapus.</p>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">Tanggal & Jam</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4 text-center">Jumlah Mutasi</th>
                        <th class="p-4">Keterangan / Aktivitas Sistem</th>
                        <th class="p-4">Admin Penanggung Jawab</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutations as $mutation)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="p-4 text-gray-600">{{ $mutation->created_at->format('d M Y, H:i') }}</td>
                        <td class="p-4 font-bold text-gray-900">{{ $mutation->product->product_name }}</td>
                        <td class="p-4 text-center">
                            @if($mutation->quantity > 0)
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded-full border border-green-300">
                                    +{{ $mutation->quantity }}
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-1 rounded-full border border-red-300">
                                    {{ $mutation->quantity }}
                                </span>
                            @endif
                        </td>
                        <td class="p-4 italic text-gray-600">{{ $mutation->notes ?? 'Tidak ada catatan' }}</td>
                        <td class="p-4 text-sm text-gray-700">{{ $mutation->user->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-400">Belum ada riwayat mutasi stok dari sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
