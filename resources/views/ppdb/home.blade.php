<x-ppdb-layout title="Beranda">
    <!-- Hero -->
    <div class="relative h-64 md:h-80 rounded-2xl overflow-hidden shadow-lg border border-gray-200 mb-10">
        <img src="{{ asset('images/hero-sekolah.jpg') }}" alt="SMA Santo Paulus Pontianak" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-blue-900/70 flex items-center justify-center">
            <div class="text-center px-6 text-white">
                <span class="inline-block px-3 py-1 bg-yellow-400/20 border border-yellow-400/40 text-yellow-100 text-xs font-bold rounded uppercase tracking-wider mb-3">
                    Penerimaan Peserta Didik Baru
                </span>
                <h1 class="text-3xl md:text-4xl font-bold mb-2 leading-tight">SPMB 2027/2028</h1>
                <p class="text-lg md:text-xl opacity-95">SMA Santo Paulus Pontianak</p>
            </div>
        </div>
    </div>

    <!-- Info grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-12">
        <div class="bg-white p-5 rounded-xl shadow border border-gray-100 text-center">
            <div class="text-blue-600 text-2xl mb-2">📅</div>
            <p class="text-xs font-bold text-blue-900 uppercase tracking-wider">Gelombang 1</p>
            <p class="text-sm text-gray-600 mt-1">1 Okt – 18 Des 2026</p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow border border-gray-100 text-center">
            <div class="text-blue-600 text-2xl mb-2">📅</div>
            <p class="text-xs font-bold text-blue-900 uppercase tracking-wider">Gelombang 2</p>
            <p class="text-sm text-gray-600 mt-1">4 Jan – 31 Mar 2027</p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow border border-gray-100 text-center">
            <div class="text-yellow-600 text-2xl mb-2">💰</div>
            <p class="text-xs font-bold text-blue-900 uppercase tracking-wider">DPP</p>
            <p class="text-sm text-gray-600 mt-1">Rp 8.000.000</p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow border border-gray-100 text-center">
            <div class="text-green-600 text-2xl mb-2">📋</div>
            <p class="text-xs font-bold text-blue-900 uppercase tracking-wider">Batas Pelunasan</p>
            <p class="text-sm text-gray-600 mt-1">31 Juli 2027</p>
        </div>
    </div>

    <!-- Two columns: welcome + quick actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">
        <div class="lg:col-span-7">
            <div class="bg-white p-8 rounded-xl shadow border border-gray-100">
                <h2 class="text-xl font-bold text-blue-900 mb-6">Selamat Datang di PPDB SMA Santo Paulus</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Website pendaftaran peserta didok baru resmi SMA Santo Paulus Pontianak untuk tahun pelajaran 2027/2028.
                    Proses pendaftaran dilakukan secara online melalui 4 langkah yang terstruktur dan terpadu.
                </p>
                <ul class="list-disc list-inside text-gray-700 space-y-3 mb-6">
                    <li><strong>Langkah 1:</strong> Isi data siswa lengkap (NIK, NISN, tempat/tanggal lahir, dll.)</li>
                    <li><strong>Langkah 2:</strong> Isi data orang tua / wali dan alamat domisili</li>
                    <li><strong>Langkah 3:</strong> Unggah berkas pendukung (foto, ijazah, rapor)</li>
                    <li><strong>Langkah 4:</strong> Upload bukti transfer pembayaran DPP</li>
                </ul>
                <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                    <h3 class="font-bold text-blue-900 mb-2">Butuh Bantuan?</h3>
                    <p class="text-sm text-blue-800 mb-3">Hubungi panitia PPDB melalui WhatsApp atau datang langsung ke sekolahan selama jam layanan.</p>
                    <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">
                        💬 Chat WhatsApp Panitia
                    </a>
                </div>
            </div>
        </div>
        <div class="lg:col-span-5">
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="font-bold text-lg text-blue-900 mb-5">Layanan Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('ppdb.daftar.form') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold shadow-sm transition flex items-center justify-between">
                        <span>Daftar PPDB Sekarang</span>
                        <span class="text-xs opacity-80">→</span>
                    </a>
                    <a href="{{ route('ppdb.biaya') }}" class="block w-full border border-gray-200 hover:border-blue-300 hover:bg-blue-50 text-gray-700 px-5 py-3 rounded-lg text-sm font-medium transition flex items-center justify-between">
                        <span>Lihat Biaya Pendidikan</span>
                        <span class="text-xs opacity-60">ℹ</span>
                    </a>
                    <a href="{{ route('ppdb.cek.form') }}" class="block w-full border border-gray-200 hover:border-green-300 hover:bg-green-50 text-gray-700 px-5 py-3 rounded-lg text-sm font-medium transition flex items-center justify-between">
                        <span>Cek Status Pendaftaran</span>
                        <span class="text-xs opacity-60">🔍</span>
                    </a>
                    <a href="{{ route('ppdb.panduan') }}" class="block w-full border border-gray-200 hover:border-amber-300 hover:bg-amber-50 text-gray-700 px-5 py-3 rounded-lg text-sm font-medium transition flex items-center justify-between">
                        <span>Panduan Pendaftaran</span>
                        <span class="text-xs opacity-60">📖</span>
                    </a>
                </div>
            </div>
            <div class="mt-6 bg-blue-900 p-6 rounded-xl text-white">
                <h4 class="font-bold text-lg mb-3">Informasi Penting</h4>
                <ul class="text-sm text-blue-200 space-y-2">
                    <li>• Pendaftaran dibuka untuk Gelombang 1 &amp; 2</li>
                    <li>• Diskon DPP hingga 25% untuk kategori YPSB</li>
                    <li>• Kwitansi dicetak setelah status diterima</li>
                    <li>• Pelunasan paling lambat 31 Juli 2027</li>
                </ul>
            </div>
        </div>
    </div>
</x-ppdb-layout>
