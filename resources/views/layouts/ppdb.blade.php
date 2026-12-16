<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPDB') - SMA Santo Paulus Pontianak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', system-ui, -apple-system, sans-serif; }
        [x-cloak] { display: none !important; }
        .print-only { display: none !important; }
        .no-print { display: block !important; }
        .page-a4 {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 20mm;
            box-sizing: border-box;
        }
        @media print {
            body { background: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            .page-a4 { margin: 0; box-shadow: none; }
            .no-print-btn { display: none; }
            a[href]:after { content: none; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <!-- Top contact bar -->
    <div class="bg-blue-900 text-white text-xs sm:text-sm px-4 sm:px-6 lg:px-8 py-2">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3 text-sm">
                <span class="flex items-center gap-1">📞 0812-3456-7890</span>
                <span class="flex items-center gap-1">✉️ ppdb@smasantopaulus.sch.id</span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-sm">
                <span>Jl. Arif Rahman Hakim No.92, Pontianak</span>
                <span>Kode Pos 78122</span>
            </div>
        </div>
    </div>

    <!-- Main navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-10 w-10">
                    <div>
                        <div class="font-bold text-xl text-blue-900 tracking-tight leading-tight">SMA Santo Paulus</div>
                        <div class="text-xs text-gray-600 font-medium leading-tight">Pontianak • PPDB 2027/2028</div>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('ppdb.home') }}" class="px-4 py-3 {{ request()->routeIs('ppdb.home') ? 'bg-blue-50 text-blue-700 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }} transition">Beranda</a>
                    <a href="{{ route('ppdb.biaya') }}" class="px-4 py-3 {{ request()->routeIs('ppdb.biaya') ? 'bg-blue-50 text-blue-700 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }} transition">Biaya</a>
                    <a href="{{ route('ppdb.beasiswa') }}" class="px-4 py-3 {{ request()->routeIs('ppdb.beasiswa') ? 'bg-blue-50 text-blue-700 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }} transition">Beasiswa</a>
                    <a href="{{ route('ppdb.panduan') }}" class="px-4 py-3 {{ request()->routeIs('ppdb.panduan') ? 'bg-blue-50 text-blue-700 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }} transition">Panduan</a>
                    <a href="{{ route('ppdb.faq') }}" class="px-4 py-3 {{ request()->routeIs('ppdb.faq') ? 'bg-blue-50 text-blue-700 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }} transition">FAQ</a>
                    <a href="{{ route('ppdb.cek.form') }}" class="px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-md shadow-sm transition">Cek Status Pendaftaran</a>
                </div>

                <div class="flex items-center gap-3">
                    @if(auth()->check())
                        <div class="text-sm text-gray-700 font-medium">{{ auth()->user()->name }}</div>
                        @if(auth()->user()->isPpdbAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition shadow-sm">Admin PPDB</a>
                            <form method="POST" action="{{ route('ppdb.logout') }}" class="inline no-print">
                                @csrf
                                <button type="submit" class="text-gray-600 hover:text-gray-900 text-sm font-medium">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('ppdb.daftar.form') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md text-sm font-medium transition shadow-sm">Daftar PPDB</a>
                            <form method="POST" action="{{ route('ppdb.logout') }}" class="inline no-print">
                                @csrf
                                <button type="submit" class="text-gray-600 hover:text-gray-900 text-sm font-medium">Keluar</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('ppdb.login') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium underline">Masuk</a>
                        <a href="{{ route('ppdb.daftar.form') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md text-sm font-medium transition shadow-sm">Daftar Sekarang</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 no-print">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-start gap-3">
                <span class="text-green-600">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg flex items-start gap-3">
                <span class="text-red-600">✕</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
                <div class="font-semibold text-red-900 mb-1">Mohon perbaiki kesalahan berikut:</div>
                <ul class="list-disc list-inside text-sm mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Konten -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-blue-900 text-white mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-8 w-8">
                        <div class="font-bold text-lg text-white leading-tight">SMA Santo Paulus<br><span class="text-xs font-normal text-blue-200 leading-tight">Pontianak</span></div>
                    </div>
                    <p class="text-sm text-blue-100 leading-relaxed">
                        Terakreditasi A • Melayani Penerimaan Peserta Didik Baru (PPDB) Tahun Pelajaran 2027/2028
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-blue-100 mb-4">Pendaftaran</h4>
                    <ul class="space-y-2 text-sm text-blue-200">
                        <li><a href="{{ route('ppdb.daftar.form') }}" class="hover:text-white">Formulir Pendaftaran</a></li>
                        <li><a href="{{ route('ppdb.biaya') }}" class="hover:text-white">Biaya Pendidikan</a></li>
                        <li><a href="{{ route('ppdb.panduan') }}" class="hover:text-white">Panduan Daftar</a></li>
                        <li><a href="{{ route('ppdb.cek.form') }}" class="hover:text-white">Cek Status</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-blue-100 mb-4">Kontak Panitia</h4>
                    <ul class="space-y-2 text-sm text-blue-200">
                        <li class="flex items-start gap-2">📞 <span>0812-3456-7890</span></li>
                        <li class="flex items-start gap-2">✉️ <span>ppdb@smasantopaulus.sch.id</span></li>
                        <li class="flex items-start gap-2">📍 <span class="max-w-xs">Jl. Arif Rahman Hakim No.92, Pontianak</span></li>
                        <li class="flex items-start gap-2">🕒 <span>Senin–Jumat 08.00–15.00 WIB</span></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-blue-100 mb-4">Pembayaran</h4>
                    <ul class="space-y-2 text-sm text-blue-200">
                        <li class="font-mono text-yellow-200">BNI 6617710032</li>
                        <li class="text-xs text-blue-300">a.n. YPSB SMA STO PAULUS</li>
                        <li class="mt-2 p-3 bg-blue-800 rounded border border-blue-700">
                            <div class="font-bold text-yellow-200 text-sm">Batas Pelunasan</div>
                            <div class="text-xs text-blue-300">31 Juli 2027</div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-blue-800 text-center text-xs text-blue-300">
                &copy; {{ now()->year }} Panitia PPDB SMA Santo Paulus Pontianak SPMB 2027/2028. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
</body>
</html>
