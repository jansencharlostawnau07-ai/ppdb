<x-ppdb-layout title="Masuk Pendaftar">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-200 mb-8">
            <div class="text-center mb-6">
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-12 w-12 mx-auto mb-3">
                <h2 class="text-xl font-bold text-blue-900">Masuk Pendaftar</h2>
            </div>

            <form action="{{ route('ppdb.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input name="email" type="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input name="password" type="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Masuk</button>
            </form>

            <div class="mt-6 border-t border-gray-200 pt-6 text-center">
                <p class="text-sm text-gray-600 mb-3">atau masuk dengan</p>
                <a href="{{ route('ppdb.google.redirect') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
                    🔐 Masuk dengan Google
                </a>
            </div>
        </div>

        <div class="text-center text-sm text-gray-600">
            Belum punya akun? <a href="{{ route('ppdb.daftar.form') }}" class="text-blue-600 hover:text-blue-700 font-medium">Daftar sekarang</a>
        </div>
    </div>
</x-ppdb-layout>
