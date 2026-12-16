<x-ppdb-layout title="Detail Pendaftar">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-xl font-bold text-blue-900">{{ $pendaftar->nama_siswa }}</h2>
                <p class="text-sm text-gray-600">{{ $pendaftar->nomor_pendaftaran }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.edit', $pendaftar) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">Edit Data</a>
                <form method="POST" action="{{ route('admin.destroy', $pendaftar) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus data pendaftar ini? Berkas terkait juga akan dihapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">Hapus</button>
                </form>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border border-gray-100 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-800">Status</h3>
                <form method="POST" action="{{ route('admin.status', $pendaftar) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="p-1 border rounded text-sm">
                        @foreach(config('ppdb.status') as $s)
                            <option value="{{ $s }}" {{ $pendaftar->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-sm font-bold
                @if($pendaftar->status === 'diterima') bg-green-100 text-green-700
                @elseif($pendaftar->status === 'diverifikasi') bg-blue-100 text-blue-700
                @elseif($pendaftar->status === 'pending') bg-yellow-100 text-yellow-700
                @else bg-red-100 text-red-700
                @endif">
                {{ $pendaftar->status }}
            </span>
            @if($pendaftar->tanggal_verifikasi)
                <p class="text-xs text-gray-500 mt-1">Diubah pada {{ $pendaftar->tanggal_verifikasi->format('d M Y H:i') }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold mb-4 text-blue-900">Data Siswa</h3>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">NIK:</span> {{ $pendaftar->nik }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">NISN:</span> {{ $pendaftar->nisn ?? '-' }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Tempat, Tgl Lahir:</span> {{ $pendaftar->tempat_lahir }}, {{ $pendaftar->tanggal_lahir?->format('d M Y') }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Jenis Kelamin:</span> {{ $pendaftar->jenis_kelamin }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Agama:</span> {{ $pendaftar->agama }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Kategori:</span> {{ $pendaftar->kategori_pendaftar }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Asal Sekolah:</span> {{ $pendaftar->asal_sekolah }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold mb-4 text-blue-900">Orang Tua / Wali</h3>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Nama:</span> {{ $pendaftar->nama_wali }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Pekerjaan:</span> {{ $pendaftar->pekerjaan_wali }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Penghasilan:</span> {{ $pendaftar->penghasilan_wali }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">No HP:</span> {{ $pendaftar->no_hp_wali }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold mb-4 text-blue-900">Pembayaran</h3>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Nominal DPP:</span> Rp {{ number_format($pendaftar->nominal_dpp ?? 0, 0, ',', '.') }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Nominal SPP:</span> Rp {{ number_format($pendaftar->nominal_spp ?? 0, 0, ',', '.') }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Diskon:</span> {{ $pendaftar->diskon_persen }}%</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Total Dibayar:</span> Rp {{ number_format($pendaftar->total_dibayar ?? 0, 0, ',', '.') }}</p>
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Batas Pelunasan:</span> {{ $pendaftar->batas_pelunasan?->format('d M Y') }}</p>
                @if($pendaftar->bukti_transfer)
                    <a href="{{ route('ppdb.berkas', $pendaftar->bukti_transfer) }}" target="_blank" class="text-blue-600 hover:underline text-sm">Lihat Bukti Transfer</a>
                @endif
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('admin.kartu', $pendaftar) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold flex-1 text-center">Cetak Kartu Peserta</a>
            <a href="{{ route('admin.kwitansi', $pendaftar) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-semibold flex-1 text-center {{ $pendaftar->status !== 'diterima' ? 'opacity-50 cursor-not-allowed' : '' }}">Cetak Kwitansi</a>
        </div>

        <div class="mt-8">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">← Kembali ke dashboard</a>
        </div>
    </div>
</x-ppdb-layout>
