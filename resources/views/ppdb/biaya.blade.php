<x-ppdb-layout title="Biaya Pendidikan">
    <h2 class="text-xl font-bold text-blue-900 mb-6">Biaya Pendidikan SPMB 2027/2028</h2>

    <!-- Tabel biaya -->
    <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 mb-8">
        <h3 class="font-bold text-lg text-blue-900 mb-4">Struktur Biaya</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-600 text-sm">
                        <th class="pb-3 font-medium">Jenis Biaya</th>
                        <th class="pb-3 text-right font-medium">Nominal</th>
                        <th class="pb-3 text-right font-medium text-sm text-gray-500">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-100">
                        <td class="py-3">DPP (Dana Pendidikan Pokok)</td>
                        <td class="py-3 text-right font-semibold">Rp 8.000.000</td>
                        <td class="py-3 text-right text-sm text-gray-500">Sekali kali saat pendaftaran</td>
                    </tr>
                    <tr>
                        <td class="py-3">SPP Juli 2027</td>
                        <td class="py-3 text-right font-semibold">Rp 725.000</td>
                        <td class="py-3 text-right text-sm text-gray-500">Per bulan</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel diskon -->
    <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 mb-8">
        <h3 class="font-bold text-lg text-blue-900 mb-4">Diskon DPP Berdasarkan Kategori</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-600 text-sm">
                        <th class="pb-3 font-medium">Kategori Pendaftar</th>
                        <th class="pb-3 text-right font-medium">Diskon DPP</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-100">
                        <td class="py-3">YPSB</td>
                        <td class="py-3 text-right font-semibold text-green-700">25%</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="py-3">Suster</td>
                        <td class="py-3 text-right font-semibold text-green-700">15%</td>
                    </tr>
                    <tr>
                        <td class="py-3">Umum</td>
                        <td class="py-3 text-right font-semibold text-green-700">10%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kalkulator -->
    <div class="bg-blue-50 p-6 rounded-2xl shadow border border-blue-100 mb-8">
        <h3 class="font-bold text-lg text-blue-900 mb-4 flex items-center gap-2">🧮 Kalkulator Biaya</h3>
        <form id="kalkulatorBiaya" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select id="kategori" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="U">Umum (10%)</option>
                    <option value="S">Suster (15%)</option>
                    <option value="Y">YPSB (25%)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">SPP</label>
                <select id="spp" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="725000">Rp 725.000</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" onclick="hitungBiaya()" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Hitung</button>
            </div>
        </form>

        <div id="hasilBiaya" class="mt-6 p-4 bg-white border border-gray-200 rounded-lg hidden">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm text-gray-600">Total yang harus dibayar:</span>
                <span class="text-2xl font-bold text-blue-900 font-mono" id="totalBiaya">Rp 0</span>
            </div>
            <p class="text-xs text-gray-500 mt-2">Batas pelunasan: 31 Juli 2027</p>
            <p class="text-xs text-gray-500">Rekening: BNI 6617710032 a.n. YPSB SMA STO PAULUS</p>
        </div>
    </div>

    <script>
        function hitungBiaya() {
            const kategori = document.getElementById('kategori').value;
            const spp = parseInt(document.getElementById('spp').value);

            const dpp = 8000000;
            const diskon = { Y: 25, S: 15, U: 10 }[kategori];
            const dppSetelahDiskon = dpp * (1 - diskon / 100);
            const total = dppSetelahDiskon + spp;

            const el = document.getElementById('hasilBiaya');
            const totalEl = document.getElementById('totalBiaya');
            el.classList.remove('hidden');
            totalEl.innerText = 'Rp ' + total.toLocaleString('id-ID');
        }
    </script>
</x-ppdb-layout>
