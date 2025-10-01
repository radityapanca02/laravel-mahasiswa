<!DOCTYPE html>
<html>

<head>
    <title>Edit Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">
    <div class="container mx-auto">
        <h1 class="text-xl font-bold mb-4">Edit Mahasiswa</h1>
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST"
            class="bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')

            <label class="block mb-2">Nama</label>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="border p-2 w-full mb-3">

            <label class="block mb-2">NIM</label>
            <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="border p-2 w-full mb-3">

            <label class="block mb-2">Jurusan</label>
            <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" class="border p-2 w-full mb-3">

            <button class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </form>
    </div>
</body>

</html>