<x-ppdb-layout title="Beasiswa">
    <h2 class="text-xl font-bold mb-6 text-blue-900 flex items-center gap-2">🎓 Informasi Beasiswa</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
            <h3 class="font-bold text-lg text-blue-900 mb-3">Beasiswa Prestasi</h3>
            <p class="text-gray-700 text-sm mb-3">Diberikan kepada peserta didik baru yang memiliki prestasi akademik atau non-akademik yang tercatat.</p>
            <ul class="list-disc list-inside text-sm text-gray-600 space-y-2 mb-4">
                <li>Potongan DPP hingga 25% untuk kategori YPSB.</li>
                <li>Persyaratan: raport nilai rata-rata minimal 80.</li>
                <li>Berlaku untuk Gelombang 1 dan 2.</li>
            </ul>
            <a href="{{ route('ppdb.daftar.form') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Daftar dengan kategori YPSB →</a>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
            <h3 class="font-bold text-lg text-blue-900 mb-3">Beasiswa Suster</h3>
            <p class="text-gray-700 text-sm mb-3">Khusus untuk calon siswa yang berasal dari lingkungan suster/keagamaan.</p>
            <ul class="list-disc list-inside text-sm text-gray-600 space-y-2 mb-4">
                <li>Diskon DPP 15%.</li>
                <li>Perlukan rekomendasi dari yayasan/konregasi.</li>
                <li>Berkas rekomendasi diunggah pada langkah berkas.</li>
            </ul>
            <a href="{{ route('ppdb.daftar.form') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Daftar dengan kategori Suster →</a>
        </div>
    </div>

    <div class="bg-blue-50 p-6 rounded-2xl shadow border border-blue-100">
        <h3 class="font-bold mb-2 text-blue-900 flex items-center gap-2">📋 Cara Pengajuan</h3>
        <p class="text-gray-700 text-sm">Berkas beasiswa dapat diunggah pada langkah upload berkas saat pendaftaran atau diserahkan langsung ke panitia PPDB di sekolah.</p>
    </div>
</x-ppdb-layout>
