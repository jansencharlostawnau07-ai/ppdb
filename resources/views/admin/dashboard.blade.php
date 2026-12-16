<x-ppdb-layout title="Dashboard Admin PPDB">
    <h2 class="text-2xl font-bold mb-6 text-blue-900">Dashboard Admin PPDB</h2>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        @foreach(['total' => 'Total', 'pending' => 'Pending', 'diverifikasi' => 'Diverifikasi', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $key => $label)
            <div class="bg-white p-5 rounded-xl shadow border border-gray-100">
                <div class="text-xs font-medium text-gray-500 uppercase mb-1">{{ $label }}</div>
                <div class="text-2xl font-bold text-blue-900">{{ $stats[$key] }}</div>
            </div>
        @endforeach
    </div>

    <!-- Filter & search -->
    <div class="bg-white p-6 rounded-xl shadow border border-gray-100 mb-8">
        <form method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input name="search" value="{{ $search ?? '' }}" placeholder="Nomor, nama, atau NIK" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="p-2 border border-gray-300 rounded">
                    <option value="">Semua</option>
                    @foreach(config('ppdb.status') as $s)
                        <option value="{{ $s }}" {{ ($status ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold">Filter</button>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold">Reset</a>
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nomor</th>
                        <th class="px-4 py-3 font-medium">Nama Siswa</th>
                        <th class="px-4 py-3 font-medium">NIK</th>
                        <th class="px-4 py-3 font-medium text-center">Kelas</th>
                        <th class="px-4 py-3 font-medium text-center">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pendaftar as $p)
                        <tr>
                            <td class="px-4 py-3 font-mono">{{ $p->nomor_pendaftaran }}</td>
                            <td class="px-4 py-3">{{ $p->nama_siswa }}</td>
                            <td class="px-4 py-3 font-mono">{{ $p->nik }}</td>
                            <td class="px-4 py-3 text-center">{{ $p->kelas ? $p->kelas->nama_kelas : '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex px-2 py-1 rounded text-xs font-bold
                                    @if($p->status === 'diterima') bg-green-100 text-green-700
                                    @elseif($p->status === 'diverifikasi') bg-blue-100 text-blue-700
                                    @elseif($p->status === 'pending') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700
                                    @endif">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.show', $p) }}" class="text-blue-600 hover:underline text-sm">Detail</a>
                                <a href="{{ route('admin.edit', $p) }}" class="ml-2 text-gray-600 hover:text-gray-900 text-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $pendaftar->links() }}
        </div>
    </div>

    <div class="mt-6 text-right">
        <a href="{{ route('admin.export') }}" class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-2.5 rounded-lg font-semibold">Export CSV</a>
    </div>
</x-ppdb-layout>
