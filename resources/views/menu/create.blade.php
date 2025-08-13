<x-layout.default>
    <h1 class="text-xl font-bold mb-4">Tambah Menu</h1>

    <form action="{{ route('menu.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label>Nama Menu:</label>
            <input type="text" name="name" class="w-full border p-2" required>
        </div>
        <div>
            <label>Harga:</label>
            <input type="number" name="price" class="w-full border p-2" required>
        </div>
        <button class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</x-layout.default>
