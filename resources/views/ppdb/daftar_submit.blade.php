<x-ppdb-layout title="Konfirmasi Pendaftaran">
    <h2 class="text-xl font-bold mb-6 text-blue-900 flex items-center gap-2">📋 Konfirmasi Data Pendaftaran</h2>
    <p class="text-sm text-gray-600 mb-6">Periksa kembali data sebelum dikirim. Data yang benar akan diproses panitia.</p>

    <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 mb-6">
        <table class="w-full text-left text-sm space-y-3">
            @foreach($data as $key => $value)
                @php
                    $label = ucfirst(str_replace('_', ' ', $key));
                @endphp
                <tr class="border-b border-gray-50 py-3">
                    <td class="w-1/3 font-medium text-gray-600">{{ $label }}</td>
                    <td class="text-gray-800">{{ $value }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <form action="{{ route('ppdb.daftar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @foreach($data as $key => $value)
            @if(!in_array($key, ['foto','ijazah','rapor','bukti_transfer','current_step']))
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach

        <div class="border-t border-gray-200 pt-6">
            <h4 class="font-bold mb-3 text-blue-900 flex items-center gap-2">📎 Berkas (konfirmasi pengunggahan)</h4>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Siswa</label>
                    <input name="foto" type="file" accept="image/*" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Ijazah</label>
                    <input name="ijazah" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Rapor</label>
                    <input name="rapor" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Bukti Transfer</label>
                    <input name="bukti_transfer" type="file" accept="image/*,.pdf" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
            </div>
        </div>

        <div class="flex justify-end mt-8 pt-6 border-t border-gray-100">
            <a href="{{ route('ppdb.daftar.form') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold mr-3 transition">Ubah Data</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-10 py-2.5 rounded-lg font-semibold text-lg shadow-sm transition">Ya, Kirim Pendaftaran</button>
        </div>
    </form>
</x-ppdb-layout>
