<x-ppdb-layout title="Kartu Peserta">
    <div class="max-w-md mx-auto">
        <!-- Kartu peserta (cetak A4) -->
        <div id="kartu" class="page-a4 print-only mb-8">
            <div class="bg-blue-900 p-6 border-b-4 border-yellow-400">
                <div class="flex justify-between items-center mb-2">
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-10 w-10">
                    <div class="text-right">
                        <div class="text-sm font-bold text-yellow-200 uppercase tracking-wider">SMA Santo Paulus</div>
                        <div class="text-xs text-blue-200">Pontianak</div>
                    </div>
                </div>
                <div class="border-t border-yellow-400/30 pt-2 mt-2">
                    <div class="text-xs font-bold text-white uppercase tracking-widest">Kartu Peserta PPDB SPMB 2027/2028</div>
                </div>
            </div>

            <div class="p-6 border border-gray-200 border-t-0">
                <div class="flex items-center gap-4 mb-6">
                    @if($pendaftar->foto && file_exists(storage_path('app/private/'.$pendaftar->foto)))
                        <img src="{{ route('ppdb.berkas', $pendaftar->foto) }}" class="h-20 w-20 rounded border-2 border-gray-200">
                    @else
                        <div class="h-20 w-20 rounded border-2 border-gray-200 flex items-center justify-center text-gray-400 text-xs font-bold">Foto</div>
                    @endif
                    <div class="flex-1">
                        <div class="text-lg font-bold">{{ $pendaftar->nama_siswa }}</div>
                        <div class="text-sm text-gray-600 font-mono">{{ $pendaftar->nomor_pendaftaran }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-bold text-blue-900 uppercase tracking-wider">Penerimaan</div>
                        <div class="text-xs font-bold text-green-700">{{ ucfirst($pendaftar->status) }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                    <div class="bg-gray-50 p-3 rounded border border-gray-100">
                        <div class="text-xs text-gray-500 uppercase">NIK</div>
                        <div class="font-mono font-semibold">{{ $pendaftar->nik }}</div>
                    </div>
                    <div class="bg-gray-50 p-3 rounded border border-gray-100">
                        <div class="text-xs text-gray-500 uppercase">NISN</div>
                        <div class="font-mono font-semibold">{{ $pendaftar->nisn ?? '-' }}</div>
                    </div>
                    <div class="bg-gray-50 p-3 rounded border border-gray-100 col-span-2">
                        <div class="text-xs text-gray-500 uppercase">Asal Sekolah</div>
                        <div class="font-semibold">{{ $pendaftar->asal_sekolah }}</div>
                    </div>
                    <div class="bg-gray-50 p-3 rounded border border-gray-100">
                        <div class="text-xs text-gray-500 uppercase">Kelas</div>
                        <div class="font-semibold">{{ $pendaftar->kelas ? $pendaftar->kelas->nama_kelas : '-' }}</div>
                    </div>
                    <div class="bg-gray-50 p-3 rounded border border-gray-100">
                        <div class="text-xs text-gray-500 uppercase">Gelombang</div>
                        <div class="font-semibold">{{ $pendaftar->gelombang }}</div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200 flex justify-between text-xs text-gray-500">
                    <div>
                        <div class="font-bold text-gray-800">Cetak:</div>
                        <div>{{ now()->format('d M Y H:i') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-800">SMA Santo Paulus Pontianak</div>
                        <div>Jl. Arif Rahman Hakim No.92, Pontianak</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview web (non-print) -->
        <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 no-print">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-blue-900">Kartu Peserta</h3>
                <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded">
                    Siap Cetak
                </span>
            </div>
            <p class="text-sm text-gray-600 mb-4">Kartu peserta akan dicetak dalam kertas A4. Pastikan status pendaftaran Anda adalah <strong>Diterima</strong>.</p>
            <div class="flex gap-3">
                <button onclick="window.print()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition no-print-btn">
                    🖨️ Cetak Kartu
                </button>
                <a href="{{ route('ppdb.home') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold text-center transition">Kembali</a>
            </div>
        </div>
    </div>
</x-ppdb-layout>
