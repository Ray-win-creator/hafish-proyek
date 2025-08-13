<x-layout.default>
    <h1>latihan CRUD laravel5</h1>
{{-- tombol pindah halaman ke create /halaman tambah datanya --}}
<a href="{{ route('laravel5s.create') }}" class="btn btn-primary mb-3">Create</a>

{{-- menampilkan pesan sukses jika ada --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
{{-- menampilkan pesan error jika ada --}}
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
{{-- menampilkan data --}}
<table>
    <thead>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>action</th>
        </tr>
    </thead>
    <body>
        @foreach ($items as $item )
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->email }}</td>
            <td>
                {{-- tombol edit --}}
                <a href="{{ route('laravel5s.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                {{-- tombol delete --}}
                <form action="{{ route('laravel5s.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
</table>
</x-layout.default>