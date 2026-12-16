<x-ppdb-layout title="Hasil Cek Status">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-200 text-center mb-8">
            <h2 class="text-xl font-bold mb-2 text-blue-900">{{ $pendaftar->nama_siswa }}</h2>
            <p class="text-sm text-gray-600 mb-6 font-mono">{{ $pendaftar->nomor_pendaftaran }}</p>

            <div class="mb-6">
                <span class="inline-flex px-4 py-1.5 rounded-full text-sm font-bold
                    @if($pendaftar->status === 'diterima') bg-green-100 text-green-700
                    @elseif($pendaftar->status === 'diverifikasi') bg-blue-100 text-blue-700
                    @elseif($pendaftar->status === 'pending') bg-amber-100 text-amber-700
                    @else bg-red-100 text-red-700
                    @endif">
                    {{ ucfirst($pendaftar->status) }}
                </span>
            </div>

            <table class="w-full text-left text-sm mb-6">
                <tbody>
                    <tr class="border-b border-gray-100 py-2">
                        <td class="w-1/3 text-gray-600 font-medium">Kelas</td>
                        <td>{{ $pendaftar->kelas ? $pendaftar->kelas->nama_kelas : '-' }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 py-2">
                        <td class="w-1/3 text-gray-600 font-medium">Gelombang</td>
                        <td>{{ $pendaftar->gelombang }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 py-2">
                        <td class="w-1/3 text-gray-600 font-medium">Kategori</td>
                        <td>{{ $pendaftar->kategori_pendaftar }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 py-2">
                        <td class="w-1/3 text-gray-600 font-medium">Nominal DPP</td>
                        <td class="font-mono">Rp {{ number_format($pendaftar->nominal_dpp ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="border-b border-gray-100 py-2">
                        <td class="w-1/3 text-gray-600 font-medium">Total Dibayar</td>
                        <td class="font-mono">Rp {{ number_format($pendaftar->total_dibayar ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            @if($pendaftar->status === 'diterima')
                <div class="flex gap-3 justify-center">
                    <a href="{{ route('ppdb.kartu', $pendaftar->nomor_pendaftaran) }}" target="_blank" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Cetak Kartu Peserta</a>
                    <a href="{{ route('ppdb.kwitansi', $pendaftar->nomor_pendaftaran) }}" target="_blank" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Cetak Kwitansi</a>
                </div>
            @else
                <p class="text-sm text-gray-500 mt-6">Kartu peserta dan kwitansi akan tersedia setelah status diterima.</p>
            @endif

            <div class="mt-8">
                <a href="{{ route('ppdb.home') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">← Kembali ke beranda</a>
            </div>
        </div>
    </div>
</x-ppdb-layout>
