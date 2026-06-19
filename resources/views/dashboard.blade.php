<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Gudang Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">Total Stok Produk</div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">{{ $totalProducts }} <span class="text-lg font-normal">Item</span></div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">Total Pesanan Diproses</div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">{{ $totalOrders }} <span class="text-lg font-normal">Pesanan</span></div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-gray-500 text-sm font-medium uppercase">Total Paket Retur / Cancel</div>
                    <div class="mt-2 text-3xl font-bold text-gray-800">{{ $totalReturns }} <span class="text-lg font-normal">Paket</span></div>
                </div>

            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    Selamat bertugas, <strong>{{ Auth::user()->name }}</strong>! Jangan lupa cek status retur hari ini.
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
