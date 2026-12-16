<x-ppdb-layout title="Beranda">
    <!-- Hero -->
    <div class="relative h-64 md:h-80 rounded-xl overflow-hidden mb-8 shadow-lg border border-gray-200">
        <img src="{{ asset('images/hero-sekolah.jpg') }}" alt="Foto Sekolah" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
            <div class="text-center text-white px-6">
                <h1 class="text-3xl md:text-5xl font-bold mb-2">Penerimaan Peserta Didik Baru</h1>
                <p class="text-lg md:text-xl">SPMB 2027/2028 • SMA Santo Paulus Pontianak</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-lg shadow border border-gray-100">
            <div class="text-blue-600 text-2xl mb-3">📅</div>
            <h3 class="font-bold mb-2">Gelombang 1</h3>
            <p class="text-sm text-gray-600">1 Okt – 18 Des 2026</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow border border-gray-100">
            <div class="text-blue-600 text-2xl mb-3">📅</div>
            <h3 class="font-bold mb-2">Gelombang 2</h3>
            <p class="text-sm text-gray-600">4 Jan – 31 Mar 2027</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow border border-gray-100">
            <div class="text-blue-600 text-2xl mb-3">💰</div>
            <h3 class="font-bold mb-2">DPP</h3>
            <p class="text-sm text-gray-600">Rp 8.000.000</p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-lg shadow border border-gray-100">
        <h2 class="text-xl font-bold mb-6 text-blue-900">Selamat Datang di PPDB SMA Santo Paulus</h2>
        <p class="text-gray-700 mb-4">
            Website pendaftaran peserta didok baru resmi SMA Santo Paulus Pontianak untuk tahun pelajaran 2027/2028.
            Proses pendaftaran dilakukan secara online melalui 4 langkah sederhana.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('ppdb.daftar.form') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold text-center">Daftar Sekarang</a>
            <a href="{{ route('ppdb.biaya') }}" class="bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold text-center">Lihat Biaya</a>
            <a href="{{ route('ppdb.cek.form') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-semibold text-center">Cek Status</a>
        </div>
    </div>
</x-ppdb-layout>
