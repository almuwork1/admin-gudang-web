<x-app-layout>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-bold mb-4">Tambah Kategori Baru</h2>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium">Nama Kategori</label>
                    <input type="text" name="category_name" class="w-full border rounded p-2 mt-1" required>
                </div>
                <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
