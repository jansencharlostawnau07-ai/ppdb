<x-ppdb-layout title="Detail Kelas">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-blue-900">Detail Kelas</h2>
            <table class="w-full text-left text-sm">
                <tbody>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Nama Kelas</td><td>{{ $kelas->nama_kelas }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Tingkat</td><td>{{ $kelas->tingkat }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Jurusan</td><td>{{ $kelas->jurusan ?? '-' }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Kapasitas</td><td>{{ $kelas->kapasitas }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Terdaftar</td><td>{{ $kelas->pendaftar->count() }}</td></tr>
                </tbody>
            </table>
            <div class="mt-6 flex gap-3">
                <a href="{{ route('admin.kelas.edit', $kelas) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold text-sm shadow-sm transition">Edit</a>
                <a href="{{ route('admin.kelas.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-lg font-semibold text-sm transition">Kembali</a>
            </div>
        </div>
    </div>
</x-ppdb-layout>
