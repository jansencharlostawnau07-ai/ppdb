<x-ppdb-layout title="Masuk Admin PPDB">
    <div class="max-w-md mx-auto">
        <div class="bg-white p-8 rounded-2xl shadow border border-gray-200">
            <div class="text-center mb-6">
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-12 w-12 mx-auto mb-3">
                <h2 class="text-xl font-bold text-blue-900">Masuk Admin PPDB</h2>
                <p class="text-xs text-gray-500 mt-1">SMA Santo Paulus Pontianak</p>
            </div>

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input name="password" type="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition">Masuk Admin</button>
            </form>

            <p class="mt-5 text-xs text-center text-gray-500">
                Default: admin@smasantopaulus.sch.id / ppdb123
            </p>
        </div>
    </div>
</x-ppdb-layout>
