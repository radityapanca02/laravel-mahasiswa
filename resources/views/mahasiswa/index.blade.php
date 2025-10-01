<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold mb-4">Data Mahasiswa</h1>

        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('mahasiswa.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Tambah</a>

            <form action="{{ route('mahasiswa.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari Mahasiswa..."
                    class="border p-2 rounded w-64">
                <button class="bg-gray-600 text-white px-4 py-2 rounded">Search</button>
            </form>
        </div>

        @if ($message = Session::get('success'))
            <div class="bg-green-100 text-green-700 p-2 mb-3 rounded">{{ $message }}</div>
        @endif

        <table class="min-w-full mt-4 bg-white border rounded shadow">
            <thead>
                <tr class="bg-gray-200">
                    <th class="py-2 px-4 border">Nama</th>
                    <th class="py-2 px-4 border">NIM</th>
                    <th class="py-2 px-4 border">Jurusan</th>
                    <th class="py-2 px-4 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswas as $mhs)
                    <tr class="hover:bg-gray-100">
                        <td class="py-2 px-4 border">{{ $mhs->nama }}</td>
                        <td class="py-2 px-4 border">{{ $mhs->nim }}</td>
                        <td class="py-2 px-4 border">{{ $mhs->jurusan }}</td>
                        <td class="py-2 px-4 border flex gap-2">
                            <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $mahasiswas->links() }}</div>
    </div>
</body>

</html>