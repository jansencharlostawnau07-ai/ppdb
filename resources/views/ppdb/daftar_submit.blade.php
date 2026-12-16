<x-ppdb-layout title="Konfirmasi Pendaftaran">
    <h2 class="text-2xl font-bold mb-6 text-blue-900">Konfirmasi Data Pendaftaran</h2>
    <p class="text-sm text-gray-600 mb-6">Periksa kembali data sebelum dikirim. Data yang benar akan diproses panitia.</p>

    <div class="bg-white p-6 rounded-lg shadow border border-gray-100 mb-6">
        <table class="w-full text-left text-sm">
            <tbody>
                @foreach($data as $key => $value)
                    @php
                        $label = ucfirst(str_replace('_', ' ', $key));
                    @endphp
                    <tr class="border-b border-gray-50 py-3">
                        <td class="w-1/3 font-medium text-gray-600">{{ $label }}</td>
                        <td class="text-gray-800">{{ $value }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form action="{{ route('ppdb.daftar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @foreach($data as $key => $value)
            @if(!in_array($key, ['foto','ijazah','rapor','bukti_transfer','current_step']))
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach

        <div class="border-t border-gray-200 pt-6 flex justify-end">
            <a href="{{ route('ppdb.daftar.form') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold mr-3">Ubah Data</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-8 py-2.5 rounded-lg font-semibold text-lg">Ya, Kirim Pendaftaran</button>
        </div>
    </form>
</x-ppdb-layout>
