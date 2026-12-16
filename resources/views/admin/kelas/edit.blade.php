<x-ppdb-layout title="Edit Kelas">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-blue-900">Edit Kelas</h2>
            <form action="{{ route('admin.kelas.update', $kelas) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Kelas <span class="text-red-500">*</span></label>
                    <input name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tingkat <span class="text-red-500">*</span></label>
                    <input name="tingkat" value="{{ old('tingkat', $kelas->tingkat) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jurusan</label>
                    <input name="jurusan" value="{{ old('jurusan', $kelas->jurusan) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kapasitas <span class="text-red-500">*</span></label>
                    <input name="kapasitas" type="number" value="{{ old('kapasitas', $kelas->kapasitas) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div class="flex justify-end mt-6">
                    <a href="{{ route('admin.kelas.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold mr-3 transition">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-ppdb-layout>
