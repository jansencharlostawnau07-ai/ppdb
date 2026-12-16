<x-ppdb-layout title="Cek Status Pendaftaran">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-xl shadow border border-gray-200">
            <h2 class="text-xl font-bold mb-6 text-blue-900">Cek Status Pendaftaran</h2>
            <form action="{{ route('ppdb.cek.status') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Pendaftaran <span class="text-red-500">*</span></label>
                    <input name="nomor_pendaftaran" value="{{ old('nomor_pendaftaran') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500" placeholder="PPDB-2027-0001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white w-full px-6 py-2.5 rounded-lg font-semibold">Lihat Status</button>
            </form>
        </div>
    </div>
</x-ppdb-layout>
