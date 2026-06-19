<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between mb-6">
            <h2 class="text-xl font-bold">Daftar Supplier</h2>
            <a href="{{ route('suppliers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Supplier</a>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Telepon</th>
                        <th class="p-4">Alamat</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $s)
                    <tr class="border-b">
                        <td class="p-4">{{ $s->supplier_name }}</td>
                        <td class="p-4">{{ $s->phone }}</td>
                        <td class="p-4">{{ $s->address }}</td>
                        <td class="p-4 text-center">
                            <a href="{{ route('suppliers.edit', $s->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-4">Edit</a>
                            <form action="{{ route('suppliers.destroy', $s->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
