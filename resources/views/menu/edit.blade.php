<x-layout.default>
    <h1 class="text-xl font-bold mb-4">Edit Menu</h1>

    <form action="{{ route('menu.update', $menu->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label>Nama Menu:</label>
            <input type="text" name="name" value="{{ $menu->name }}" class="w-full border p-2" required>
        </div>
        <div>
            <label>Harga:</label>
            <input type="number" name="price" value="{{ $menu->price }}" class="w-full border p-2" required>
        </div>
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</x-layout.default>
