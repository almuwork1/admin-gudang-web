<x-app-layout>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Catat Paket Retur Masuk</h2>

            <form action="{{ route('package-returns.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Hubungkan ke No. Invoice</label>
                    <select name="order_id" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Invoice --</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}">{{ $order->invoice_number }} - {{ $order->customer_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nomor Resi Pengembalian (Tracking Number)</label>
                    <input type="text" name="tracking_number" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: JX123456789" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Alasan Cancel / Retur</label>
                    <textarea name="reason" rows="3" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Barang cacat produksi atau salah kirim ukuran" required></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kondisi Barang</label>
                        <select name="item_condition" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="good">Good (Bagus / Layak Jual)</option>
                            <option value="damaged">Damaged (Rusak / Cacat)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tindakan Gudang (Action Taken)</label>
                        <select name="action_taken" class="w-full border border-gray-300 rounded p-2 mt-1 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="restocked">Restocked (Masuk Stok Gudang Lagi)</option>
                            <option value="rejected">Rejected (Dibuang / Dikembalikan ke Vendor)</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('package-returns.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan Data Retur</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
