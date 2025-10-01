<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa - Halaman Publik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 p-6">
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold mb-4">Daftar Mahasiswa</h1>

        <form action="{{ url('/') }}" method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari mahasiswa..."
                class="border p-2 rounded w-64">
            <button class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
        </form>

        <table class="min-w-full bg-white border rounded shadow">
            <thead>
                <tr class="bg-gray-200">
                    <th class="py-2 px-4 border">Nama</th>
                    <th class="py-2 px-4 border">NIM</th>
                    <th class="py-2 px-4 border">Jurusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswas as $mhs)
                    <tr class="hover:bg-gray-100">
                        <td class="py-2 px-4 border">{{ $mhs->nama }}</td>
                        <td class="py-2 px-4 border">{{ $mhs->nim }}</td>
                        <td class="py-2 px-4 border">{{ $mhs->jurusan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-3">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $mahasiswas->links() }}</div>
    </div>
</body>

</html>