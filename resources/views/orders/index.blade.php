<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Manajemen Pesanan Keluar</h2>
            <a href="{{ route('orders.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Buat Pesanan Baru
            </a>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">No. Invoice</th>
                        <th class="p-4">Nama Pelanggan</th>
                        <th class="p-4">Tanggal Order</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi Perubahan Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="p-4 font-bold text-gray-900">{{ $order->invoice_number }}</td>
                        <td class="p-4">{{ $order->customer_name }}</td>
                        <td class="p-4">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="p-4 text-center">
                            @if($order->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-1 rounded border border-yellow-400">PENDING</span>
                            @elseif($order->status == 'shipped')
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded border border-green-400">SHIPPED</span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-1 rounded border border-red-400">CANCELLED</span>
                            @endif
                        </td>
                        <td class="p-4 text-center space-x-2">
                            @if($order->status == 'pending')
                                <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="shipped">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold py-1 px-3 rounded">
                                        🚀 Kirim
                                    </button>
                                </form>

                                <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-1 px-3 rounded">
                                        ❌ Cancel
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400 italic">Selesai (Tidak bisa diubah)</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-400">Belum ada data pesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
