<x-ppdb-layout title="Manajemen Pembayaran">
    <h2 class="text-2xl font-bold mb-6 text-blue-900">Manajemen Pembayaran</h2>
    <div class="bg-white p-6 rounded-xl shadow border border-gray-100 mb-6">
        <div class="flex justify-between items-center mb-4">
            <span class="text-sm text-gray-600">{{ $pembayaran->total() }} data pembayaran</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">No Pendaftaran</th>
                        <th class="px-4 py-3 font-medium">Nama Siswa</th>
                        <th class="px-4 py-3 font-medium">Jenis</th>
                        <th class="px-4 py-3 font-medium text-right">Nominal</th>
                        <th class="px-4 py-3 font-medium text-right">Dibayar</th>
                        <th class="px-4 py-3 font-medium text-center">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pembayaran as $p)
                        <tr>
                            <td class="px-4 py-3 font-mono">{{ $p->pendaftar->nomor_pendaftaran }}</td>
                            <td class="px-4 py-3">{{ $p->pendaftar->nama_siswa }}</td>
                            <td class="px-4 py-3">{{ $p->jenis_pembayaran }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($p->nominal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($p->nominal_dibayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex px-2 py-1 rounded text-xs font-bold
                                    @if($p->status === 'lunas') bg-green-100 text-green-700
                                    @elseif($p->status === 'partial') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700
                                    @endif">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.pembayaran.show', $p) }}" class="text-blue-600 hover:underline text-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada data pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-ppdb-layout>
