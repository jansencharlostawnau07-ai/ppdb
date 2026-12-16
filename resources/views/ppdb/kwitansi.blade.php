<x-ppdb-layout title="Kwitansi Pembayaran">
    @if($pendaftar->status !== 'diterima')
        <div class="max-w-md mx-auto">
            <div class="bg-white p-8 rounded-2xl shadow border border-gray-100 text-center mb-8">
                <div class="text-red-500 text-4xl mb-4">🔒</div>
                <h2 class="text-xl font-bold text-blue-900 mb-2">Kwitansi Tidak Tersedia</h2>
                <p class="text-gray-600 mb-6">Kwitansi hanya dapat dicetak setelah status pendaftaran berubah menjadi <strong>Diterima</strong>.</p>
                <a href="{{ route('ppdb.cek.form') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Cek Status Pendaftaran</a>
            </div>
        </div>
    @else
        <div class="max-w-md mx-auto">
            <!-- Kwitansi (cetak A4) -->
            <div id="kwitansi" class="page-a4 print-only mb-8">
                <div class="text-center mb-8">
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-12 w-12 mx-auto mb-3">
                    <div class="text-xl font-bold text-blue-900">SMA Santo Paulus Pontianak</div>
                    <div class="text-sm text-blue-700">Jl. Arif Rahman Hakim No.92, Pontianak</div>
                    <div class="border-b-4 border-yellow-400 mt-3"></div>
                    <div class="text-lg font-bold text-blue-900 mt-4">Kwitansi Pembayaran PPDB</div>
                    <div class="text-xs text-gray-600 mt-1">SPMB Tahun Pelajaran 2027/2028</div>
                </div>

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

                <table class="w-full text-sm mb-8">
                    <thead>
                        <tr class="border-b-2 border-gray-800">
                            <th class="py-3 text-left text-gray-600 font-semibold">No</th>
                            <th class="py-3 text-left text-gray-600 font-semibold">Keterangan</th>
                            <th class="py-3 text-right text-gray-600 font-semibold">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-200 py-3">
                            <td class="text-center">1</td>
                            <td class="text-gray-800">DPP (setelah diskon)</td>
                            <td class="text-right font-mono font-semibold">Rp {{ number_format($pendaftar->nominal_dpp ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-b border-gray-200 py-3">
                            <td class="text-center">2</td>
                            <td class="text-gray-800">SPP Juli 2027</td>
                            <td class="text-right font-mono font-semibold">Rp {{ number_format($pendaftar->nominal_spp ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="py-3 font-bold bg-gray-50">
                            <td class="text-center"></td>
                            <td class="text-gray-800">Total</td>
                            <td class="text-right font-mono font-bold text-blue-900">Rp {{ number_format(($pendaftar->nominal_dpp ?? 0) + ($pendaftar->nominal_spp ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="grid grid-cols-2 gap-6 pt-6 border-t border-gray-200 text-xs text-gray-600">
                    <div>
                        <div class="font-bold text-gray-800">Yang Membayar</div>
                        <div class="mt-2">{{ $pendaftar->nama_siswa }}</div>
                        <div class="mt-1">{{ $pendaftar->nik }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-800">Penerima</div>
                        <div class="mt-2">Panitia PPDB<br>SMA Santo Paulus Pontianak</div>
                    </div>
                </div>

                <div class="mt-8 text-center text-xs text-gray-500">
                    Terima kasih atas pembayaran Anda. Simpan kwitansi ini sebagai bukti pembayaran resmi.<br>
                    Dokumen ini dicetak dari sistem PPDB SMA Santo Paulus Pontianak.
                </div>
            </div>

            <!-- Preview web (non-print) -->
            <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 no-print">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg text-blue-900">Kwitansi Pembayaran</h3>
                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded">
                        Status: Diterima
                    </span>
                </div>
                <p class="text-sm text-gray-600 mb-4">Kwitansi akan dicetak dalam kertas A4 sebagai bukti pembayaran resmi.</p>
                <div class="flex gap-3">
                    <button onclick="window.print()" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition no-print-btn">
                        🖨️ Cetak Kwitansi
                    </button>
                    <a href="{{ route('ppdb.home') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold text-center transition">Kembali</a>
                </div>
            </div>
        </div>
    @endif
</x-ppdb-layout>
