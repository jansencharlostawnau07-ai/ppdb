<x-ppdb-layout title="Kwitansi Pembayaran">
    @if($pendaftar->status !== 'diterima')
        <div class="max-w-md mx-auto">
            <div class="bg-white p-8 rounded-xl shadow border border-gray-200 text-center">
                <div class="text-red-500 text-4xl mb-4">🔒</div>
                <h2 class="text-xl font-bold text-blue-900 mb-2">Kwitansi Tidak Tersedia</h2>
                <p class="text-gray-600 mb-6">Kwitansi hanya dapat dicetak setelah status pendaftaran diterima.</p>
                <a href="{{ route('ppdb.cek.form') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Cek Status</a>
            </div>
        </div>
    @else
        <div class="max-w-md mx-auto">
            <!-- Kwitansi (cetak) -->
            <div id="kwitansi" class="bg-white p-8 border-2 border-gray-800 rounded-lg shadow-lg mb-8 max-w-md mx-auto">
                <div class="text-center mb-6">
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-10 w-10 mx-auto mb-2">
                    <div class="text-xl font-bold text-blue-900">SMA Santo Paulus Pontianak</div>
                    <div class="text-sm text-gray-600">Kwitansi Pembayaran PPDB SPMB 2027/2028</div>
                </div>

                <hr class="border-b-2 border-gray-800 mb-6">

                <div class="flex justify-between mb-6">
                    <div>
                        <div class="font-bold text-lg">Nomor Kwitansi</div>
                        <div class="font-mono text-xl">{{ $pendaftar->nomor_kwitansi ?? '-' }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-600">Tanggal</div>
                        <div class="font-medium">{{ $pendaftar->tanggal_kwitansi?->format('d M Y') ?? now()->format('d M Y') }}</div>
                    </div>
                </div>

                <table class="w-full text-sm mb-6">
                    <thead>
                        <tr class="border-b border-gray-800">
                            <th class="py-2 text-left text-gray-600">Keterangan</th>
                            <th class="py-2 text-right text-gray-600">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-200 py-3">
                            <td class="text-gray-800">DPP (setelah diskon)</td>
                            <td class="text-right font-mono font-medium">Rp {{ number_format($pendaftar->nominal_dpp ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-b border-gray-200 py-3">
                            <td class="text-gray-800">SPP Juli 2027</td>
                            <td class="text-right font-mono font-medium">Rp {{ number_format($pendaftar->nominal_spp ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="py-3 font-bold bg-gray-50">
                            <td class="text-gray-800">Total</td>
                            <td class="text-right font-mono font-bold text-blue-900">Rp {{ number_format(($pendaftar->nominal_dpp ?? 0) + ($pendaftar->nominal_spp ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="grid grid-cols-2 gap-4 pt-6 border-t border-gray-200 text-xs text-gray-600">
                    <div>
                        <div class="font-bold">Penerima</div>
                        <div class="mt-2">Panitia PPDB<br>SMA Santo Paulus Pontianak</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold">Yang Membayar</div>
                        <div class="mt-2">{{ $pendaftar->nama_siswa }}</div>
                    </div>
                </div>

                <div class="mt-6 text-center text-xs text-gray-500">
                    Terima kasih atas pembayaran Anda. Simpan kwitansi ini sebagai bukti pembayaran.
                </div>
            </div>

            <div class="text-center">
                <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-semibold">Cetak Kwitansi</button>
                <a href="{{ route('ppdb.home') }}" class="text-blue-600 hover:text-blue-700 text-sm ml-4">Kembali</a>
            </div>
        </div>
    @endif
</x-ppdb-layout>
