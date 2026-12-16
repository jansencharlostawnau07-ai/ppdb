<x-ppdb-layout title="Daftar PPDB">
    <h2 class="text-2xl font-bold mb-6 text-blue-900">Formulir Pendaftaran</h2>
    <p class="text-sm text-gray-600 mb-6">Isi data dengan lengkap dan benar. Setiap langkah akan disimpan otomatis.</p>

    <!-- Progress -->
    <div class="flex w-full justify-between mb-8 px-2">
        @for($i = 1; $i <= 4; $i++)
            <div class="flex-1 text-center" id="step-indicator-{{ $i }}">
                <div class="inline-flex h-8 w-8 items-center justify-center rounded-full border-2
                    {{ $step >= $i ? 'bg-blue-600 border-blue-600 text-white' : 'bg-gray-100 border-gray-300 text-gray-400' }}
                    font-bold text-sm">
                    {{ $i }}
                </div>
                <p class="mt-1 text-xs
                    {{ $step >= $i ? 'text-blue-600 font-semibold' : 'text-gray-500' }}">
                    @if($i === 1) Data Siswa
                    @elseif($i === 2) Orang Tua
                    @elseif($i === 3) Upload Berkas
                    @else Bukti Transfer
                    @endif
                </p>
            </div>
            @if($i < 4)
                <div class="flex-1 h-0.5 mx-2"
                     class="{{ $step > $i ? 'bg-gray-300' : 'bg-gray-200' }}"></div>
            @endif
        @endfor
    </div>

    <form id="formDaftar" action="{{ route('ppdb.daftar.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- STEP 1: DATA SISWA -->
        <div id="step-1" class="step-panel {{ $step >= 1 ? '' : 'hidden' }} bg-white p-8 rounded-xl shadow border border-gray-200 mb-6">
            <h3 class="text-lg font-bold mb-4 text-blue-900">Langkah 1: Data Siswa</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap Siswa <span class="text-red-500">*</span></label>
                    <input name="nama_siswa" value="{{ old('nama_siswa', $data['nama_siswa'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK <span class="text-red-500">*</span></label>
                    <input name="nik" maxlength="16" value="{{ old('nik', $data['nik'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500" placeholder="16 digit">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NISN</label>
                    <input name="nisn" maxlength="10" value="{{ old('nisn', $data['nisn'] ?? '') }}" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500" placeholder="10 digit (kosongkan jika belum punya)">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input name="tempat_lahir" value="{{ old('tempat_lahir', $data['tempat_lahir'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $data['tanggal_lahir'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                    <select name="agama" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        <option>Islam</option>
                        <option>Kristen</option>
                        <option>Katholik</option>
                        <option>Hindu</option>
                        <option>Buddha</option>
                        <option>Konghucu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Pendaftar <span class="text-red-500">*</span></label>
                    <select name="kategori_pendaftar" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        <option value="Y">YPSB (diskon 25%)</option>
                        <option value="S">Suster (diskon 15%)</option>
                        <option value="U">Umum (diskon 10%)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah <span class="text-red-500">*</span></label>
                    <input name="asal_sekolah" value="{{ old('asal_sekolah', $data['asal_sekolah'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="button" onclick="nextStep(1, 2)" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold">Selanjutnya</button>
            </div>
        </div>

        <!-- STEP 2: DATA ORANG TUA / WALI -->
        <div id="step-2" class="step-panel hidden bg-white p-8 rounded-xl shadow border border-gray-200 mb-6">
            <h3 class="text-lg font-bold mb-4 text-blue-900">Langkah 2: Data Orang Tua / Wali</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Wali <span class="text-red-500">*</span></label>
                    <input name="nama_wali" value="{{ old('nama_wali', $data['nama_wali'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Wali <span class="text-red-500">*</span></label>
                    <input name="pekerjaan_wali" value="{{ old('pekerjaan_wali', $data['pekerjaan_wali'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penghasilan Wali <span class="text-red-500">*</span></label>
                    <input name="penghasilan_wali" value="{{ old('penghasilan_wali', $data['penghasilan_wali'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No HP Wali <span class="text-red-500">*</span></label>
                    <input name="no_hp_wali" value="{{ old('no_hp_wali', $data['no_hp_wali'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="3" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">{{ old('alamat', $data['alamat'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No HP Siswa <span class="text-red-500">*</span></label>
                    <input name="no_hp" value="{{ old('no_hp', $data['no_hp'] ?? '') }}" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Siswa</label>
                    <input name="email" type="email" value="{{ old('email', $data['email'] ?? '') }}" class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-between mt-6">
                <button type="button" onclick="prevStep(2, 1)" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold">Sebelumnya</button>
                <button type="button" onclick="nextStep(2, 3)" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold">Selanjutnya</button>
            </div>
        </div>

        <!-- STEP 3: UPLOAD BERKAS -->
        <div id="step-3" class="step-panel hidden bg-white p-8 rounded-xl shadow border border-gray-200 mb-6">
            <h3 class="text-lg font-bold mb-4 text-blue-900">Langkah 3: Upload Berkas</h3>
            <p class="text-sm text-gray-600 mb-6">Format: JPG/PNG/PDF. Maksimal 2 MB (foto) dan 4 MB (berkas lain).</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Siswa <span class="text-red-500">*</span></label>
                    <input name="foto" type="file" accept="image/*" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ijazah <span class="text-red-500">*</span></label>
                    <input name="ijazah" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rapor <span class="text-red-500">*</span></label>
                    <input name="rapor" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="flex justify-between mt-6">
                <button type="button" onclick="prevStep(3, 2)" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold">Sebelumnya</button>
                <button type="button" onclick="nextStep(3, 4)" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold">Selanjutnya</button>
            </div>
        </div>

        <!-- STEP 4: BUKTI TRANSFER -->
        <div id="step-4" class="step-panel hidden bg-white p-8 rounded-xl shadow border border-gray-200 mb-6">
            <h3 class="text-lg font-bold mb-4 text-blue-900">Langkah 4: Bukti Transfer</h3>
            <div class="bg-amber-50 p-4 rounded-lg border border-amber-200 mb-6">
                <h4 class="font-bold text-amber-900 mb-2">Rekening PPDB</h4>
                <p class="text-sm text-amber-800 font-mono mb-2">BNI 6617710032 a.n. YPSB SMA STO PAULUS</p>
                <p class="text-xs text-amber-600">Transfer DPP sesuai nominal setelah diskon. Simpan bukti transfer untuk diunggah.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Transfer <span class="text-red-500">*</span></label>
                <input name="bukti_transfer" type="file" accept="image/*,.pdf" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kelas <span class="text-red-500">*</span></label>
                    <select name="kelas_id" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->tingkat }} {{ $k->jurusan ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gelombang <span class="text-red-500">*</span></label>
                    <select name="gelombang" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        <option value="1">Gelombang 1 (1 Okt – 18 Des 2026)</option>
                        <option value="2">Gelombang 2 (4 Jan – 31 Mar 2027)</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-between mt-8">
                <button type="button" onclick="prevStep(4, 3)" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold">Sebelumnya</button>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-8 py-2.5 rounded-lg font-semibold text-lg">Kirim Pendaftaran</button>
            </div>
        </div>

        <input type="hidden" name="current_step" id="current_step" value="1">
    </form>

    <script>
        const stepPanels = document.querySelectorAll('.step-panel');
        const indicators = document.querySelectorAll('[id^="step-indicator-"]');

        function showStep(n) {
            stepPanels.forEach(p => p.classList.add('hidden'));
            document.getElementById('step-' + n).classList.remove('hidden');
            document.getElementById('current_step').value = n;

            indicators.forEach((el, i) => {
                const num = i + 1;
                if (num <= n) {
                    el.querySelector('div').className = 'inline-flex h-8 w-8 items-center justify-center rounded-full border-2 bg-blue-600 border-blue-600 text-white font-bold text-sm';
                    el.querySelector('p').className = 'mt-1 text-xs text-blue-600 font-semibold';
                } else {
                    el.querySelector('div').className = 'inline-flex h-8 w-8 items-center justify-center rounded-full border-2 bg-gray-100 border-gray-300 text-gray-400 font-bold text-sm';
                    el.querySelector('p').className = 'mt-1 text-xs text-gray-500';
                }
            });
        }

        function nextStep(from, to) {
            const form = document.getElementById('formDaftar');
            // Simpan draft lewat AJAX (hanya input teks step ini)
            const data = {};
            new FormData(form).forEach((val, key) => {
                if (key !== '_token' && key !== 'current_step' && !key.startsWith('foto') && !key.startsWith('ijazah') && !key.startsWith('rapor') && !key.startsWith('bukti_transfer')) {
                    data[key] = val;
                }
            });

            fetch('{{ route('ppdb.daftar.draft') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ step: to, data: data })
            }).then(() => showStep(to));
        }

        function prevStep(from, to) {
            showStep(to);
        }

        // Tampilkan step yang sesuai saat pertama kali dimuat
        document.addEventListener('DOMContentLoaded', () => {
            showStep({{ $step }});
        });
    </script>
</x-ppdb-layout>
