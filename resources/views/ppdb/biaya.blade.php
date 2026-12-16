<x-ppdb-layout title="Biaya Pendaftaran">
    <h2 class="text-2xl font-bold mb-6 text-blue-900">Biaya Pendaftaran SPMB 2027/2028</h2>

    <div class="bg-white p-6 rounded-lg shadow border border-gray-100 mb-8">
        <h3 class="font-bold mb-4">Struktur Biaya</h3>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-gray-600 text-sm">
                    <th class="pb-3">Jenis Biaya</th>
                    <th class="pb-3 text-right">Nominal</th>
                    <th class="pb-3 text-right">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-gray-100">
                    <td class="py-3">DPP (Dana Pendidikan Pokok)</td>
                    <td class="py-3 text-right font-semibold">Rp 8.000.000</td>
                    <td class="py-3 text-right text-sm text-gray-500">Sekali kali</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-3">SPP Juli 2027</td>
                    <td class="py-3 text-right font-semibold">Rp 725.000</td>
                    <td class="py-3 text-right text-sm text-gray-500">Per bulan</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-white p-6 rounded-lg shadow border border-gray-100 mb-8">
        <h3 class="font-bold mb-4">Diskon Berdasarkan Kategori</h3>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-gray-600 text-sm">
                    <th class="pb-3">Kategori Pendaftar</th>
                    <th class="pb-3 text-right">Diskon DPP</th>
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

    <div class="bg-blue-50 p-6 rounded-lg shadow border border-blue-100 mb-8">
        <h3 class="font-bold mb-4 text-blue-900">Kalkulator Biaya</h3>
        <form id="kalkulatorBiaya" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Pendaftar</label>
                <select id="kategori" class="w-full p-2 border border-gray-300 rounded">
                    <option value="U">Umum (diskon 10%)</option>
                    <option value="S">Suster (diskon 15%)</option>
                    <option value="Y">YPSB (diskon 25%)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih SPP</label>
                <select id="spp" class="w-full p-2 border border-gray-300 rounded">
                    <option value="725000">SPP Juli 2027: Rp 725.000</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" onclick="hitungBiaya()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded font-semibold">Hitung</button>
            </div>
        </form>

        <div id="hasilBiaya" class="mt-6 p-4 bg-white border border-gray-200 rounded hidden">
            <p class="text-sm text-gray-600 mb-2">Total yang harus dibayar:</p>
            <p class="text-2xl font-bold text-blue-900" id="totalBiaya">Rp 0</p>
            <p class="text-xs text-gray-500 mt-2">Batas pelunasan: 31 Juli 2027</p>
            <p class="text-xs text-gray-500">Nomor rekening BNI: 6617710032 a.n. YPSB SMA STO PAULUS</p>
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
