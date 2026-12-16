<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPDB') - SMA Santo Paulus Pontianak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo Sekolah" class="h-10 w-10">
                    <span class="font-bold text-xl text-blue-900 tracking-tight">SMA Santo Paulus<br><span class="text-sm font-normal text-gray-600 leading-tight">Pontianak</span></span>
                </div>

                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-700">
                    <a href="{{ route('ppdb.home') }}" class="{{ request()->routeIs('ppdb.home') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">Beranda</a>
                    <a href="{{ route('ppdb.biaya') }}" class="{{ request()->routeIs('ppdb.biaya') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">Biaya</a>
                    <a href="{{ route('ppdb.beasiswa') }}" class="{{ request()->routeIs('ppdb.beasiswa') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">Beasiswa</a>
                    <a href="{{ route('ppdb.panduan') }}" class="{{ request()->routeIs('ppdb.panduan') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">Panduan</a>
                    <a href="{{ route('ppdb.faq') }}" class="{{ request()->routeIs('ppdb.faq') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">FAQ</a>
                    <a href="{{ route('ppdb.cek.form') }}" class="{{ request()->routeIs('ppdb.cek.form') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">Cek Status</a>
                </div>

                <div class="flex items-center gap-3">
                    @if(auth()->check())
                        <div class="text-sm text-gray-700">{{ auth()->user()->name }}</div>
                        @if(auth()->user()->isPpdbAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition">Admin PPDB</a>
                            <form method="POST" action="{{ route('ppdb.logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-gray-600 hover:text-gray-900 text-sm">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('ppdb.daftar.form') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded text-sm font-medium transition">Daftar PPDB</a>
                            <form method="POST" action="{{ route('ppdb.logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-gray-600 hover:text-gray-900 text-sm">Keluar</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('ppdb.login') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium underline">Masuk</a>
                        <a href="{{ route('ppdb.daftar.form') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded text-sm font-medium transition">Daftar Sekarang</a>
                    @endif
                    <button class="md:hidden text-gray-600" type="button">
                        ☰
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Konten -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-blue-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">SMA Santo Paulus Pontianak</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Jl. Arif Rahman Hakim No.92, Pontianak<br>
                        Sekolah terkemuka yang melayani pendaftaran peserta didok baru.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Rekening PPDB</h3>
                    <p class="text-sm text-gray-300">BNI: <span class="font-mono">6617••••32</span></p>
                    <p class="text-xs text-gray-400 mt-2">Nomor lengkap hanya ditampilkan pada form bukti transfer &amp; halaman sukses.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak Panitia</h3>
                    <p class="text-sm text-gray-300">WhatsApp: <a href="https://wa.me/6281234567890" class="text-blue-300 hover:text-white underline">0812-3456-7890</a></p>
                    <p class="text-xs text-gray-400 mt-2">Jam layanan: Senin–Jumat 08.00–15.00 WIB</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Penting</h3>
                    <p class="text-sm text-gray-300">Batas pelunasan: <span class="font-bold">31 Juli 2027</span></p>
                    <p class="text-xs text-gray-400 mt-2">Kwitansi hanya dicetak setelah status diterima.</p>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-700 text-center text-xs text-gray-400">
                &copy; {{ now()->year }} PPDB SMA Santo Paulus Pontianak SPMB 2027/2028. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
