<x-ppdb-layout title="Detail Pendaftar">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-xl font-bold text-blue-900 mb-1">{{ $pendaftar->nama_siswa }}</h2>
                <p class="text-sm text-gray-600">{{ $pendaftar->nomor_pendaftaran }} • {{ $pendaftar->kelas ? $pendaftar->kelas->nama_kelas : '-' }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.edit', $pendaftar) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-sm transition">Edit Data</a>
                <form method="POST" action="{{ route('admin.destroy', $pendaftar) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus data pendaftar ini? Semua berkas terkait juga akan dihapus permanen.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-sm transition">Hapus</button>
                </form>
            </div>
        </div>

        <!-- Status -->
        <div class="bg-white p-5 rounded-xl shadow border border-gray-100 mb-6">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-bold text-gray-800">Status Verifikasi</h3>
                <form method="POST" action="{{ route('admin.status', $pendaftar) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="p-1.5 border rounded text-sm bg-gray-50 focus:ring-2 focus:ring-blue-500">
                        @foreach(config('ppdb.status') as $s)
                            <option value="{{ $s }}" {{ $pendaftar->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold
                @if($pendaftar->status === 'diterima') bg-green-100 text-green-700
                @elseif($pendaftar->status === 'diverifikasi') bg-blue-100 text-blue-700
                @elseif($pendaftar->status === 'pending') bg-amber-100 text-amber-700
                @else bg-red-100 text-red-700
                @endif">
                {{ ucfirst($pendaftar->status) }}
            </span>
            @if($pendaftar->tanggal_verifikasi)
                <p class="text-xs text-gray-500 mt-1">Diperbarui pada {{ $pendaftar->tanggal_verifikasi->format('d M Y H:i') }}</p>
            @endif
        </div>

        <!-- Info cards grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold mb-4 text-blue-900 flex items-center gap-2">👤 Data Siswa</h3>
                <table class="w-full text-left text-sm space-y-3">
                    <tr><td class="w-1/3 text-gray-600 font-medium">NIK</td><td class="font-mono">{{ $pendaftar->nik }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">NISN</td><td class="font-mono">{{ $pendaftar->nisn ?? '-' }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Tempat, Tgl Lahir</td><td>{{ $pendaftar->tempat_lahir }}, {{ $pendaftar->tanggal_lahir?->format('d M Y') }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Jenis Kelamin</td><td>{{ $pendaftar->jenis_kelamin }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Agama</td><td>{{ $pendaftar->agama }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Kategori</td><td class="font-semibold">{{ $pendaftar->kategori_pendaftar }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Asal Sekolah</td><td>{{ $pendaftar->asal_sekolah }}</td></tr>
                </table>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold mb-4 text-blue-900 flex items-center gap-2">👨‍👩‍👧 Orang Tua / Wali</h3>
                <table class="w-full text-left text-sm space-y-3">
                    <tr><td class="w-1/3 text-gray-600 font-medium">Nama</td><td>{{ $pendaftar->nama_wali }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Pekerjaan</td><td>{{ $pendaftar->pekerjaan_wali }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Penghasilan</td><td>{{ $pendaftar->penghasilan_wali }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">No HP</td><td>{{ $pendaftar->no_hp_wali }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Alamat</td><td class="max-w-xs break-words">{{ $pendaftar->alamat }}</td></tr>
                </table>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold mb-4 text-blue-900 flex items-center gap-2">💰 Pembayaran</h3>
                <table class="w-full text-left text-sm space-y-3">
                    <tr><td class="w-1/3 text-gray-600 font-medium">Nominal DPP</td><td class="font-mono font-semibold">Rp {{ number_format($pendaftar->nominal_dpp ?? 0, 0, ',', '.') }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Nominal SPP</td><td class="font-mono font-semibold">Rp {{ number_format($pendaftar->nominal_spp ?? 0, 0, ',', '.') }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Diskon</td><td>{{ $pendaftar->diskon_persen }}%</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Total Dibayar</td><td class="font-mono font-semibold">Rp {{ number_format($pendaftar->total_dibayar ?? 0, 0, ',', '.') }}</td></tr>
                    <tr><td class="w-1/3 text-gray-600 font-medium">Batas Pelunasan</td><td>{{ $pendaftar->batas_pelunasan?->format('d M Y') }}</td></tr>
                    @if($pendaftar->bukti_transfer)
                        <tr>
                            <td class="w-1/3 text-gray-600 font-medium">Bukti Transfer</td>
                            <td>
                                <a href="{{ route('ppdb.berkas', $pendaftar->bukti_transfer) }}" target="_blank" class="text-blue-600 hover:underline text-sm font-medium">Lihat File</a>
                            </td>
                        </tr>
                    @endif
                </table>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold mb-4 text-blue-900 flex items-center gap-2">📄 Berkas Pendukung</h3>
                <div class="space-y-2">
                    @foreach(['foto' => 'Foto', 'ijazah' => 'Ijazah', 'rapor' => 'Rapor'] as $field => $label)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded border border-gray-100">
                            <span class="text-sm text-gray-700 font-medium">{{ $label }}</span>
                            @if($pendaftar->$field)
                                <a href="{{ route('ppdb.berkas', $pendaftar->$field) }}" target="_blank" class="text-blue-600 hover:underline text-sm font-medium">Buka File</a>
                            @else
                                <span class="text-xs text-gray-400 italic">Belum diunggah</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('admin.kartu', $pendaftar) }}" target="_blank" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold text-center shadow-sm transition">🎫 Cetak Kartu Peserta</a>
            <a href="{{ route('admin.kwitansi', $pendaftar) }}" target="_blank" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold text-center shadow-sm transition {{ $pendaftar->status !== 'diterima' ? 'opacity-50 cursor-not-allowed' : '' }}">🧾 Cetak Kwitansi</a>
        </div>

        <div class="mt-8">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">← Kembali ke dashboard</a>
        </div>
    </div>
</x-ppdb-layout>
