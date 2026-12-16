<x-ppdb-layout title="Edit Pembayaran">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-blue-900">Edit Pembayaran</h2>
            <form action="{{ route('admin.pembayaran.update', $pembayaran) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nominal</label>
                    <input name="nominal" type="number" value="{{ old('nominal', $pembayaran->nominal) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Diskon (%)</label>
                    <input name="diskon_persen" type="number" value="{{ old('diskon_persen', $pembayaran->diskon_persen) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nominal Dibayar</label>
                    <input name="nominal_dibayar" type="number" value="{{ old('nominal_dibayar', $pembayaran->nominal_dibayar) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="belum" {{ old('status', $pembayaran->status) === 'belum' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="partial" {{ old('status', $pembayaran->status) === 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="lunas" {{ old('status', $pembayaran->status) === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Batas Pelunasan</label>
                    <input name="batas_pelunasan" type="date" value="{{ old('batas_pelunasan', $pembayaran->batas_pelunasan?->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Upload Bukti Transfer (opsional)</label>
                    <input name="bukti_transfer" type="file" accept="image/*,.pdf" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div class="flex justify-end mt-6">
                    <a href="{{ route('admin.pembayaran.show', $pembayaran) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold mr-3 transition">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-ppdb-layout>
