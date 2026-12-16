<x-ppdb-layout title="Kartu Peserta">
    <div class="max-w-md mx-auto">
        <!-- Kartu peserta (cetak) -->
        <div id="kartu" class="bg-white p-6 border-4 border-blue-900 rounded-lg shadow-lg mb-8 max-w-md mx-auto" style="width: 320px;">
            <div class="flex justify-between items-start mb-4">
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-12 w-12">
                <div class="text-right">
                    <div class="text-xs text-gray-500 uppercase">SMA Santo Paulus</div>
                    <div class="text-sm font-bold text-blue-900">Kartu Peserta</div>
                </div>
            </div>

            <hr class="border-b-2 border-blue-900 mb-4">

            <div class="flex items-center gap-4 mb-4">
                @if($pendaftar->foto && file_exists(storage_path('app/private/'.$pendaftar->foto)))
                    <img src="{{ route('ppdb.berkas', $pendaftar->foto) }}" class="h-20 w-20 rounded-full border-2 border-gray-200">
                @else
                    <div class="h-20 w-20 rounded-full border-2 border-gray-200 flex items-center justify-center text-gray-400 text-sm">Foto</div>
                @endif
                <div class="flex-1">
                    <div class="font-bold text-lg">{{ $pendaftar->nama_siswa }}</div>
                    <div class="text-sm text-gray-600">{{ $pendaftar->nik }}</div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 text-sm mb-4">
                <div class="bg-gray-50 p-2 rounded">
                    <div class="text-xs text-gray-500">NIK</div>
                    <div class="font-medium">{{ $pendaftar->nik }}</div>
                </div>
                <div class="bg-gray-50 p-2 rounded">
                    <div class="text-xs text-gray-500">NISN</div>
                    <div class="font-medium">{{ $pendaftar->nisn ?? '-' }}</div>
                </div>
                <div class="bg-gray-50 p-2 rounded col-span-2">
                    <div class="text-xs text-gray-500">Asal Sekolah</div>
                    <div class="font-medium">{{ $pendaftar->asal_sekolah }}</div>
                </div>
                <div class="bg-gray-50 p-2 rounded">
                    <div class="text-xs text-gray-500">Kelas</div>
                    <div class="font-medium">{{ $pendaftar->kelas ? $pendaftar->kelas->nama_kelas : '-' }}</div>
                </div>
                <div class="bg-gray-50 p-2 rounded">
                    <div class="text-xs text-gray-500">Status</div>
                    <div class="font-medium text-green-700">{{ $pendaftar->status }}</div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-200 text-xs text-gray-500 text-center">
                Cetak dari PPDB SMA Santo Paulus Pontianak SPMB 2027/2028
            </div>
        </div>

        <div class="text-center">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold">Cetak Kartu</button>
            <a href="{{ route('ppdb.home') }}" class="text-blue-600 hover:text-blue-700 text-sm ml-4">Kembali</a>
        </div>
    </div>
</x-ppdb-layout>
