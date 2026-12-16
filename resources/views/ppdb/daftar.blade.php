<x-ppdb-layout title="Formulir Pendaftaran">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h2 class="text-xl font-bold text-blue-900 mb-2">Formulir Pendaftaran Online</h2>
            <p class="text-sm text-gray-600">Isi data dengan lengkap dan benar. Setiap langkah akan disimpan otomatis.</p>
        </div>

        <!-- Step wizard -->
        <div class="mb-8">
            <ol class="flex items-center justify-between">
                @php $steps = ['Data Siswa', 'Orang Tua', 'Berkas', 'Bukti Transfer']; @endphp
                @for($i = 1; $i <= 4; $i++)
                    <li class="flex-1 relative">
                        <div class="flex flex-col items-center">
                            <span class="w-9 h-9 rounded-full flex items-center justify-center mx-auto mb-2 font-bold text-sm border-2
                                {{ $step >= $i ? 'bg-blue-600 border-blue-600 text-white' : 'bg-gray-100 border-gray-300 text-gray-400' }}">
                                {{ $i }}
                            </span>
                            <span class="text-xs font-medium text-center
                                {{ $step === $i ? 'text-blue-600' : ($step > $i ? 'text-gray-500' : 'text-gray-400') }}">
                                {{ $steps[$i - 1] }}
                            </span>
                        </div>
                        @if($i < 4)
                            <div class="absolute top-4 left-1/2 -ml-px w-full h-0.5
                                {{ $step > $i ? 'bg-gray-300' : 'bg-gray-200' }}"></div>
                        @endif
                    </li>
                @endfor
            </ol>
        </div>

        <form id="formDaftar" action="{{ route('ppdb.daftar.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- STEP 1: DATA SISWA -->
            <div id="step-1" class="step-panel {{ $step >= 1 ? '' : 'hidden' }} bg-white p-8 rounded-2xl shadow border border-gray-200 mb-6">
                <div class="flex items-start gap-3 mb-6">
                    <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">1</div>
                    <h3 class="text-lg font-bold text-blue-900">Data Siswa</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap Siswa <span class="text-red-500">*</span></label>
                        <input name="nama_siswa" value="{{ old('nama_siswa', $data['nama_siswa'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">NIK <span class="text-red-500">*</span></label>
                        <input name="nik" maxlength="16" value="{{ old('nik', $data['nik'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="16 digit">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">NISN</label>
                        <input name="nisn" maxlength="10" value="{{ old('nisn', $data['nisn'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="10 digit (kosongkan jika belum punya)">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika masih belum memiliki NISN.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input name="tempat_lahir" value="{{ old('tempat_lahir', $data['tempat_lahir'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $data['tanggal_lahir'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="jenis_kelamin" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Agama <span class="text-red-500">*</span></label>
                        <select name="agama" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option>Islam</option>
                            <option>Kristen</option>
                            <option>Katholik</option>
                            <option>Hindu</option>
                            <option>Buddha</option>
                            <option>Konghucu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori Pendaftar <span class="text-red-500">*</span></label>
                        <select name="kategori_pendaftar" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="Y">YPSB (Diskon DPP 25%)</option>
                            <option value="S">Suster (Diskon DPP 15%)</option>
                            <option value="U">Umum (Diskon DPP 10%)</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Asal Sekolah <span class="text-red-500">*</span></label>
                        <input name="asal_sekolah" value="{{ old('asal_sekolah', $data['asal_sekolah'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="flex justify-end mt-8 pt-6 border-t border-gray-100">
                    <button type="button" onclick="nextStep(1, 2)" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-lg font-semibold text-lg shadow-sm transition">Selanjutnya</button>
                </div>
            </div>

            <!-- STEP 2: DATA ORANG TUA / WALI -->
            <div id="step-2" class="step-panel hidden bg-white p-8 rounded-2xl shadow border border-gray-200 mb-6">
                <div class="flex items-start gap-3 mb-6">
                    <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">2</div>
                    <h3 class="text-lg font-bold text-blue-900">Data Orang Tua / Wali</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Wali <span class="text-red-500">*</span></label>
                        <input name="nama_wali" value="{{ old('nama_wali', $data['nama_wali'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Pekerjaan Wali <span class="text-red-500">*</span></label>
                        <input name="pekerjaan_wali" value="{{ old('pekerjaan_wali', $data['pekerjaan_wali'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Penghasilan Wali <span class="text-red-500">*</span></label>
                        <input name="penghasilan_wali" value="{{ old('penghasilan_wali', $data['penghasilan_wali'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="Contoh: 5.000.000">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">No HP Wali <span class="text-red-500">*</span></label>
                        <input name="no_hp_wali" value="{{ old('no_hp_wali', $data['no_hp_wali'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Lengkap Domisili <span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('alamat', $data['alamat'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">No HP Siswa <span class="text-red-500">*</span></label>
                        <input name="no_hp" value="{{ old('no_hp', $data['no_hp'] ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Siswa</label>
                        <input name="email" type="email" value="{{ old('email', $data['email'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="flex justify-between mt-8 pt-6 border-t border-gray-100">
                    <button type="button" onclick="prevStep(2, 1)" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-2.5 rounded-lg font-semibold">Sebelumnya</button>
                    <button type="button" onclick="nextStep(2, 3)" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-lg font-semibold text-lg shadow-sm transition">Selanjutnya</button>
                </div>
            </div>

            <!-- STEP 3: UPLOAD BERKAS -->
            <div id="step-3" class="step-panel hidden bg-white p-8 rounded-2xl shadow border border-gray-200 mb-6">
                <div class="flex items-start gap-3 mb-6">
                    <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">3</div>
                    <h3 class="text-lg font-bold text-blue-900">Upload Berkas</h3>
                </div>
                <p class="text-sm text-gray-600 mb-6">Format: JPG, PNG, atau PDF. Maksimal 2 MB (foto) dan 4 MB (berkas lain).</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Siswa <span class="text-red-500">*</span></label>
                        <input name="foto" type="file" accept="image/*" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ijazah <span class="text-red-500">*</span></label>
                        <input name="ijazah" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Rapor <span class="text-red-500">*</span></label>
                        <input name="rapor" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="flex justify-between mt-8 pt-6 border-t border-gray-100">
                    <button type="button" onclick="prevStep(3, 2)" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-2.5 rounded-lg font-semibold">Sebelumnya</button>
                    <button type="button" onclick="nextStep(3, 4)" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-lg font-semibold text-lg shadow-sm transition">Selanjutnya</button>
                </div>
            </div>

            <!-- STEP 4: BUKTI TRANSFER -->
            <div id="step-4" class="step-panel hidden bg-white p-8 rounded-2xl shadow border border-gray-200 mb-6">
                <div class="flex items-start gap-3 mb-6">
                    <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">4</div>
                    <h3 class="text-lg font-bold text-blue-900">Bukti Transfer</h3>
                </div>
                <div class="bg-amber-50 p-5 rounded-xl border border-amber-200 mb-6">
                    <h4 class="font-bold text-amber-900 mb-2 flex items-center gap-2">🏦 Rekening Pembayaran PPDB</h4>
                    <p class="text-sm text-amber-800 font-mono mb-1">BNI 6617710032</p>
                    <p class="text-sm text-amber-800 mb-1">a.n. YPSB SMA STO PAULUS</p>
                    <p class="text-xs text-amber-600 mt-2">Transfer DPP sesuai nominal setelah diskon. Simpan bukti transfer untuk diunggah di bawah ini.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Upload Bukti Transfer <span class="text-red-500">*</span></label>
                        <input name="bukti_transfer" type="file" accept="image/*,.pdf" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Pilih Kelas <span class="text-red-500">*</span></label>
                        <select name="kelas_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->tingkat }} {{ $k->jurusan ?? '' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Gelombang <span class="text-red-500">*</span></label>
                        <select name="gelombang" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="1">Gelombang 1 (1 Okt – 18 Des 2026)</option>
                            <option value="2">Gelombang 2 (4 Jan – 31 Mar 2027)</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-between mt-8 pt-8 border-t border-gray-100">
                    <button type="button" onclick="prevStep(4, 3)" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-2.5 rounded-lg font-semibold">Sebelumnya</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-10 py-2.5 rounded-lg font-semibold text-lg shadow-sm transition">Kirim Pendaftaran</button>
                </div>
            </div>

            <input type="hidden" name="current_step" id="current_step" value="1">
        </form>
    </div>

    <script>
        const stepPanels = document.querySelectorAll('.step-panel');
        const stepNums = document.querySelectorAll('[id^="step-"] .w-9');

        function showStep(n) {
            stepPanels.forEach(p => p.classList.add('hidden'));
            document.getElementById('step-' + n).classList.remove('hidden');
            document.getElementById('current_step').value = n;

            // Update wizard indicators
            document.querySelectorAll('.flex-1.relative > div > span:first-child').forEach((el, i) => {
                const num = i + 1;
                if (num <= n) {
                    el.className = 'w-9 h-9 rounded-full flex items-center justify-center mx-auto mb-2 font-bold text-sm border-2 bg-blue-600 border-blue-600 text-white';
                } else {
                    el.className = 'w-9 h-9 rounded-full flex items-center justify-center mx-auto mb-2 font-bold text-sm border-2 bg-gray-100 border-gray-300 text-gray-400';
                }
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function nextStep(from, to) {
            const form = document.getElementById('formDaftar');
            const data = {};
            new FormData(form).forEach((val, key) => {
                if (key !== '_token' && key !== 'current_step' &&
                    !key.startsWith('foto') && !key.startsWith('ijazah') &&
                    !key.startsWith('rapor') && !key.startsWith('bukti_transfer')) {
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

        document.addEventListener('DOMContentLoaded', () => {
            showStep({{ $step }});
        });
    </script>
</x-ppdb-layout>
