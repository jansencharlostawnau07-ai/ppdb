<x-ppdb-layout title="FAQ">
    <h2 class="text-xl font-bold mb-6 text-blue-900 flex items-center gap-2">❓ Pertanyaan Sering Ditanya</h2>

    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
        @foreach([
            ['q' => 'Pendaftaran dibuka kapan?', 'a' => 'Gelombang 1: 1 Oktober – 18 Desember 2026. Gelombang 2: 4 Januari – 31 Maret 2027.'],
            ['q' => 'Biaya berapa yang harus dibayar?', 'a' => 'DPP Rp 8.000.000 (ada diskon sesuai kategori) dan SPP Juli 2027 Rp 725.000 per bulan.'],
            ['q' => 'Rekening pembayaran apa?', 'a' => 'BNI 6617710032 a.n. YPSB SMA STO PAULUS. Nomor lengkap di form bukti transfer dan halaman sukses.'],
            ['q' => 'Batas pelunasan kapan?', 'a' => '31 Juli 2027.'],
            ['q' => 'Kapan bisa mencetak kwitansi?', 'a' => 'Kwitansi hanya dapat dicetak setelah status pendaftaran berubah menjadi Diterima.'],
            ['q' => 'Saya lupa nomor pendaftaran, bagaimana?', 'a' => 'Gunakan halaman Cek Status dengan nomor pendaftaran dan tanggal lahir, atau hubungi panitia WhatsApp 0812-3456-7890.'],
        ] as $item)
            <div class="border-b border-gray-100 last:border-0 p-5">
                <p class="font-bold text-gray-800 mb-2">{{ $item['q'] }}</p>
                <p class="text-sm text-gray-600">{{ $item['a'] }}</p>
            </div>
        @endforeach
    </div>
</x-ppdb-layout>
