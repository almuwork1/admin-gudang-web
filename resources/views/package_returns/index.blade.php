<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Paket Retur/cancel</h2>
            <a href="{{ route('package-returns.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Catat Paket Retur
            </a>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">No. Invoice</th>
                        <th class="p-4">Resi Balik</th>
                        <th class="p-4">Alasan</th>
                        <th class="p-4 text-center">Kondisi Barang</th>
                        <th class="p-4 text-center">Tindakan</th>
                        <th class="p-4">Admin Unboxing</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $ret)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="p-4 font-bold text-gray-900">{{ $ret->order->invoice_number }}</td>
                        <td class="p-4">{{ $ret->tracking_number }}</td>
                        <td class="p-4 max-w-xs truncate">{{ $ret->reason }}</td>
                        <td class="p-4 text-center">
                            <span class="px-2 py-1 rounded text-xs font-bold {{ $ret->item_condition == 'good' ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-red-100 text-red-800 border border-red-300' }}">
                                {{ strtoupper($ret->item_condition) }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-2 py-1 rounded text-xs font-bold {{ $ret->action_taken == 'restocked' ? 'bg-blue-100 text-blue-800 border border-blue-300' : 'bg-gray-100 text-gray-800 border border-gray-300' }}">
                                {{ strtoupper($ret->action_taken) }}
                            </span>
                        </td>
                        <td class="p-4 text-sm text-gray-600">{{ $ret->user->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-400">Belum ada riwayat paket retur.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
