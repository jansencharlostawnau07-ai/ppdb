<x-ppdb-layout title="Dashboard Admin PPDB">
    <div class="mb-8">
        <h2 class="text-xl font-bold text-blue-900 mb-1">Dashboard Admin PPDB</h2>
        <p class="text-sm text-gray-600">Selamat datang, {{ auth()->user()->name }}. Kelola pendaftaran, verifikasi, dan pembayaran peserta didik baru.</p>
    </div>

    <!-- Stat cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        @php
            $statusColors = [
                'total' => 'blue',
                'pending' => 'amber',
                'diverifikasi' => 'blue',
                'diterima' => 'green',
                'ditolak' => 'red',
            ];
            $statusLabels = [
                'total' => 'Total Pendaftar',
                'pending' => 'Pending',
                'diverifikasi' => 'Diverifikasi',
                'diterima' => 'Diterima',
                'ditolak' => 'Ditolak',
            ];
        @endphp
        @foreach(['total', 'pending', 'diverifikasi', 'diterima', 'ditolak'] as $key)
            <?php $color = $statusColors[$key] ?? 'gray'; ?>
            <div class="bg-white p-5 rounded-xl shadow border border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $statusLabels[$key] }}</div>
                    <div class="p-2 bg-{{ $color }}-100 rounded-lg text-{{ $color }}-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($key === 'total')<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            @elseif($key === 'pending')<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            @elseif($key === 'diverifikasi')<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            @elseif($key === 'diterima')<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            @else<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            @endif
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-gray-900">{{ $stats[$key] }}</div>
            </div>
        @endforeach

        <!-- Recent registrations -->
        <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800">Pendaftaran Terbaru</h3>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nomor Pendaftaran</th>
                            <th class="px-6 py-3 font-medium">Nama Siswa</th>
                            <th class="px-6 py-3 font-medium">NIK</th>
                            <th class="px-6 py-3 font-medium text-center">Kelas</th>
                            <th class="px-6 py-3 font-medium text-center">Status</th>
                            <th class="px-6 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pendaftar as $p)
                            <tr>
                                <td class="px-6 py-4 font-mono">{{ $p->nomor_pendaftaran }}</td>
                                <td class="px-6 py-4">{{ $p->nama_siswa }}</td>
                                <td class="px-6 py-4 font-mono">{{ $p->nik }}</td>
                                <td class="px-6 py-4 text-center">{{ $p->kelas ? $p->kelas->nama_kelas : '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex px-2.5 py-1 rounded text-xs font-bold
                                        @if($p->status === 'diterima') bg-green-100 text-green-700
                                        @elseif($p->status === 'diverifikasi') bg-blue-100 text-blue-700
                                        @elseif($p->status === 'pending') bg-amber-100 text-amber-700
                                        @else bg-red-100 text-red-700
                                        @endif">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.show', $p) }}" class="text-blue-600 hover:underline text-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada data pendaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-8 text-right">
        <a href="{{ route('admin.export') }}" class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition flex items-center gap-2">
            📥 Export CSV
        </a>
    </div>
</x-ppdb-layout>
