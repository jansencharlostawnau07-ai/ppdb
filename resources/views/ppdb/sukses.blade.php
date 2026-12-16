<x-ppdb-layout title="Pendaftaran Berhasil">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-xl shadow border border-gray-200 text-center mb-8">
            <div class="text-green-600 text-4xl mb-4">✅</div>
            <h2 class="text-2xl font-bold text-blue-900 mb-2">Pendaftaran Berhasil!</h2>
            <p class="text-gray-600 mb-6">Terima kasih telah mendaftar di SMA Santo Paulus Pontianak.</p>

            @if($pendaftar)
                <div class="text-left mb-6">
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wider">Nomor Pendaftaran</p>
                    <p class="text-2xl font-mono font-bold text-blue-700 mb-1">{{ $pendaftar->nomor_pendaftaran }}</p>
                    <p class="text-sm text-gray-600">Status: <span class="font-semibold text-yellow-600">{{ $pendaftar->status }}</span></p>
                </div>
            @elseif($nomor)
                <div class="text-left mb-6">
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wider">Nomor Pendaftaran</p>
                    <p class="text-2xl font-mono font-bold text-blue-700 mb-1">{{ $nomor }}</p>
                    <p class="text-sm text-gray-600">Status: <span class="font-semibold text-yellow-600">Pending Verifikasi</span></p>
                </div>
            @endif

            <div class="bg-amber-50 p-4 rounded-lg border border-amber-200 text-left mb-6">
                <p class="font-bold text-amber-900 mb-2">Rekening Pembayaran DPP</p>
                <p class="text-sm text-amber-800 font-mono mb-1">BNI 6617710032</p>
                <p class="text-sm text-amber-800 mb-1">a.n. YPSB SMA STO PAULUS</p>
                <p class="text-xs text-amber-600 mt-2">Nomor lengkap hanya ditampilkan di halaman ini dan form bukti transfer.</p>
            </div>

            <div class="flex gap-3 justify-center">
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20{% if $pendaftar %}{{ $pendaftar->nomor_pendaftaran }}{% else %}{{ $nomor }}{% endif %}%20konfirmasi%20pendaftaran%20PPDB" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg font-semibold flex items-center gap-2">
                    💬 Konfirmasi via WA
                </a>
                <a href="{{ route('ppdb.cek.form') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold">Cek Status</a>
            </div>
        </div>
    </div>
</x-ppdb-layout>
