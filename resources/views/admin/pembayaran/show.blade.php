<x-ppdb-layout title="Detail Pembayaran">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-blue-900">Detail Pembayaran</h2>
            <p class="text-sm text-gray-600 mb-4">{{ $pembayaran->pendaftar->nomor_pendaftaran }} - {{ $pembayaran->pendaftar->nama_siswa }}</p>

            <table class="w-full text-left text-sm mb-6">
                <tbody>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Jenis</td><td>{{ $pembayaran->jenis_pembayaran }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Nominal</td><td class="font-mono">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Diskon</td><td>{{ $pembayaran->diskon_persen }}%</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Dibayar</td><td class="font-mono">Rp {{ number_format($pembayaran->nominal_dibayar, 0, ',', '.') }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Status</td><td>{{ $pembayaran->status }}</td></tr>
                    <tr class="border-b border-gray-100 py-2"><td class="w-1/3 text-gray-600 font-medium">Batas Pelunasan</td><td>{{ $pembayaran->batas_pelunasan?->format('d M Y') }}</td></tr>
                </tbody>
            </table>

            @if($pembayaran->bukti_transfer)
                <p class="text-sm mb-2"><span class="font-medium text-gray-600">Bukti Transfer:</span> <a href="{{ route('ppdb.berkas', $pembayaran->bukti_transfer) }}" target="_blank" class="text-blue-600 hover:underline">Lihat File</a></p>
            @endif

            <div class="mt-6">
                <a href="{{ route('admin.pembayaran.edit', $pembayaran) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold text-sm">Edit</a>
                <a href="{{ route('admin.pembayaran.index') }}" class="text-gray-600 hover:text-gray-900 text-sm ml-4">Kembali</a>
            </div>
        </div>
    </div>
</x-ppdb-layout>
