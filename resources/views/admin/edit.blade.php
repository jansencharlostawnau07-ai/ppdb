<x-ppdb-layout title="Edit Data Pendaftar">
    <div class="max-w-3xl mx-auto">
        <h2 class="text-xl font-bold mb-6 text-blue-900">Edit Data: {{ $pendaftar->nama_siswa }}</h2>

        <form action="{{ route('admin.update', $pendaftar) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-xl shadow border border-gray-100 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Siswa <span class="text-red-500">*</span></label>
                    <input name="nama_siswa" value="{{ old('nama_siswa', $pendaftar->nama_siswa) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK <span class="text-red-500">*</span></label>
                    <input name="nik" maxlength="16" value="{{ old('nik', $pendaftar->nik) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NISN</label>
                    <input name="nisn" maxlength="10" value="{{ old('nisn', $pendaftar->nisn) }}" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftar->tempat_lahir) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $pendaftar->tanggal_lahir?->format('Y-m-d')) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        <option value="L" {{ old('jenis_kelamin', $pendaftar->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $pendaftar->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                    <select name="agama" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        <option {{ old('agama', $pendaftar->agama) === 'Islam' ? 'selected' : '' }}>Islam</option>
                        <option {{ old('agama', $pendaftar->agama) === 'Kristen' ? 'selected' : '' }}>Kristen</option>
                        <option {{ old('agama', $pendaftar->agama) === 'Katholik' ? 'selected' : '' }}>Katholik</option>
                        <option {{ old('agama', $pendaftar->agama) === 'Hindu' ? 'selected' : '' }}>Hindu</option>
                        <option {{ old('agama', $pendaftar->agama) === 'Buddha' ? 'selected' : '' }}>Buddha</option>
                        <option {{ old('agama', $pendaftar->agama) === 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Pendaftar <span class="text-red-500">*</span></label>
                    <select name="kategori_pendaftar" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        <option value="Y" {{ old('kategori_pendaftar', $pendaftar->kategori_pendaftar) === 'YPSB' ? 'selected' : '' }}>YPSB (25%)</option>
                        <option value="S" {{ old('kategori_pendaftar', $pendaftar->kategori_pendaftar) === 'Suster' ? 'selected' : '' }}>Suster (15%)</option>
                        <option value="U" {{ old('kategori_pendaftar', $pendaftar->kategori_pendaftar) === 'Umum' ? 'selected' : '' }}>Umum (10%)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah <span class="text-red-500">*</span></label>
                    <input name="asal_sekolah" value="{{ old('asal_sekolah', $pendaftar->asal_sekolah) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">{{ old('alamat', $pendaftar->alamat) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No HP <span class="text-red-500">*</span></label>
                    <input name="no_hp" value="{{ old('no_hp', $pendaftar->no_hp) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input name="email" type="email" value="{{ old('email', $pendaftar->email) }}" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Wali <span class="text-red-500">*</span></label>
                    <input name="nama_wali" value="{{ old('nama_wali', $pendaftar->nama_wali) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Wali <span class="text-red-500">*</span></label>
                    <input name="pekerjaan_wali" value="{{ old('pekerjaan_wali', $pendaftar->pekerjaan_wali) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penghasilan Wali <span class="text-red-500">*</span></label>
                    <input name="penghasilan_wali" value="{{ old('penghasilan_wali', $pendaftar->penghasilan_wali) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No HP Wali <span class="text-red-500">*</span></label>
                    <input name="no_hp_wali" value="{{ old('no_hp_wali', $pendaftar->no_hp_wali) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Baju <span class="text-red-500">*</span></label>
                    <input name="ukuran_baju" value="{{ old('ukuran_baju', $pendaftar->ukuran_baju) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Celana <span class="text-red-500">*</span></label>
                    <input name="ukuran_celana" value="{{ old('ukuran_celana', $pendaftar->ukuran_celana) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Sepatu <span class="text-red-500">*</span></label>
                    <input name="ukuran_sepatu" value="{{ old('ukuran_sepatu', $pendaftar->ukuran_sepatu) }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas <span class="text-red-500">*</span></label>
                    <select name="kelas_id" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $pendaftar->kelas_id) === $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        @foreach(config('ppdb.status') as $s)
                            <option value="{{ $s }}" {{ old('status', $pendaftar->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h4 class="font-bold mb-3 text-blue-900">Berkas (kosongkan jika tidak ingin mengubah)</h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                        <input name="foto" type="file" accept="image/*" class="w-full p-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ijazah</label>
                        <input name="ijazah" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full p-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rapor</label>
                        <input name="rapor" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full p-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Transfer</label>
                        <input name="bukti_transfer" type="file" accept="image/*,.pdf" class="w-full p-2 border border-gray-300 rounded">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-gray-100">
                <a href="{{ route('admin.show', $pendaftar) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold mr-3">Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-lg font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-ppdb-layout>
