<x-ppdb-layout title="Manajemen Kelas">
    <h2 class="text-xl font-bold mb-6 text-blue-900">Manajemen Kelas</h2>
    <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 mb-6">
        <a href="{{ route('admin.kelas.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold text-sm mb-4 inline-block shadow-sm transition">+ Tambah Kelas</a>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nama Kelas</th>
                        <th class="px-4 py-3 font-medium">Tingkat</th>
                        <th class="px-4 py-3 font-medium">Jurusan</th>
                        <th class="px-4 py-3 font-medium text-center">Kapasitas</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kelas as $k)
                        <tr>
                            <td class="px-4 py-3">{{ $k->nama_kelas }}</td>
                            <td class="px-4 py-3">{{ $k->tingkat }}</td>
                            <td class="px-4 py-3">{{ $k->jurusan ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">{{ $k->kapasitas }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.kelas.show', $k) }}" class="text-blue-600 hover:underline text-sm">Detail</a>
                                <a href="{{ route('admin.kelas.edit', $k) }}" class="ml-3 text-gray-600 hover:text-gray-900 text-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.kelas.destroy', $k) }}" class="inline" onsubmit="return confirm('Yakin menghapus kelas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm ml-2">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-ppdb-layout>
