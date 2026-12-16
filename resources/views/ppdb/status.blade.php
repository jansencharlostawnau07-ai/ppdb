<x-ppdb-layout title="Cek Status Pendaftaran">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-200">
            <h2 class="text-xl font-bold mb-6 text-blue-900 flex items-center gap-2">🔍 Cek Status Pendaftaran</h2>
            <form action="{{ route('ppdb.cek.status') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Pendaftaran <span class="text-red-500">*</span></label>
                    <input name="nomor_pendaftaran" value="{{ old('nomor_pendaftaran') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="PPDB-2027-0001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Lihat Status</button>
            </form>
        </div>
    </div>
</x-ppdb-layout>
