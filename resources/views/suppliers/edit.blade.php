<x-app-layout>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-bold mb-4">Edit Supplier</h2>
            <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium">Nama Supplier</label>
                    <input type="text" name="supplier_name" value="{{ $supplier->supplier_name }}" class="w-full border rounded p-2 mt-1" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">No. Telepon</label>
                    <input type="text" name="phone" value="{{ $supplier->phone }}" class="w-full border rounded p-2 mt-1" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Alamat</label>
                    <textarea name="address" class="w-full border rounded p-2 mt-1" required>{{ $supplier->address }}</textarea>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>
