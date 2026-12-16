<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\PpdbDraft;
use App\Models\PpdbRegistration;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PpdbController extends Controller
{
    /* --------------------------------------------------------------- */
    /* HALAMAN STATIS                                                  */
    /* --------------------------------------------------------------- */
    public function home()
    {
        return view('ppdb.home');
    }

    public function biaya()
    {
        $config = config('ppdb.biaya');
        $diskon = config('ppdb.diskon');
        $gelombang = config('ppdb.gelombang');

        return view('ppdb.biaya', compact('config', 'diskon', 'gelombang'));
    }

    public function beasiswa()
    {
        return view('ppdb.beasiswa');
    }

    public function panduan()
    {
        return view('ppdb.panduan');
    }

    public function faq()
    {
        return view('ppdb.faq');
    }

    /* --------------------------------------------------------------- */
    /* FORMULIR DAFTAR (4 langkah)                                     */
    /* --------------------------------------------------------------- */
    public function daftarForm(Request $request)
    {
        $sessionKey = $request->session()->getId();
        $draft = PpdbDraft::where('session_key', $sessionKey)->first();

        $data = $draft ? $draft->data : [];
        $step = $draft ? $draft->step : 1;

        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('ppdb.daftar', compact('data', 'step', 'kelas'));
    }

    public function daftarSubmit(Request $request)
    {
        $sessionKey = $request->session()->getId();
        $draft = PpdbDraft::where('session_key', $sessionKey)->first();

        if (! $draft || empty($draft->data)) {
            return redirect()->route('ppdb.daftar.form')->with('error', 'Data pendaftaran belum ditemukan. Silakan daftar ulang.');
        }

        $data = $draft->data;

        return view('ppdb.daftar_submit', compact('data'));
    }

    public function saveDraft(Request $request)
    {
        $request->validate([
            'step' => ['required', 'integer', 'min:1', 'max:4'],
            'data' => ['nullable', 'array'],
        ]);

        $sessionKey = $request->session()->getId();

        PpdbDraft::updateOrCreate(
            ['session_key' => $sessionKey],
            [
                'data' => $request->input('data', []),
                'step' => $request->input('step', 1),
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'gelombang' => ['required', 'in:1,2'],
            'nama_siswa' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/', 'unique:ppdb_registrations,nik'],
            'nisn' => ['nullable', 'string', 'size:10', 'regex:/^\d{10}$/', 'unique:ppdb_registrations,nisn'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'agama' => ['required', 'string', 'max:50'],
            'kategori_pendaftar' => ['required', 'in:Y,S,U'],
            'asal_sekolah' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'nama_wali' => ['required', 'string', 'max:100'],
            'pekerjaan_wali' => ['required', 'string', 'max:100'],
            'penghasilan_wali' => ['required', 'string', 'max:100'],
            'no_hp_wali' => ['required', 'string', 'max:20'],
            'ukuran_baju' => ['required', 'string', 'max:10'],
            'ukuran_celana' => ['required', 'string', 'max:10'],
            'ukuran_sepatu' => ['required', 'string', 'max:10'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'ijazah' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'rapor' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ], [
            'nik.size' => 'NIK harus 16 digit.',
            'nik.regex' => 'NIK harus berupa angka 16 digit.',
            'nisn.size' => 'NISN harus 10 digit.',
            'nisn.regex' => 'NISN harus berupa angka 10 digit.',
            'unique' => ':attribute yang Anda masukkan sudah terdaftar.',
        ]);

        // Validasi NIK vs tanggal lahir
        $nikDate = $this->nikToDate($request->nik);
        if ($nikDate && !$nikDate->isSameDay($request->tanggal_lahir)) {
            return back()->withErrors([
                'nik' => 'NIK tidak cocok dengan tanggal lahir.',
            ])->withInput();
        }

        $sessionKey = $request->session()->getId();
        $draft = PpdbDraft::where('session_key', $sessionKey)->first();
        $buktiTransfer = null;

        if ($request->hasFile('bukti_transfer')) {
            $buktiTransfer = $request->file('bukti_transfer')->store('ppdb/bukti_transfer', 'private');
        }

        $nomor = $this->generateNomorPendaftaran($request->gelombang);

        DB::transaction(function () use ($request, $draft, $buktiTransfer, $nomor) {
            $kategoriLabel = [
                'Y' => 'YPSB',
                'S' => 'Suster',
                'U' => 'Umum',
            ][$request->kategori_pendaftar];

            $diskonPersen = config('ppdb.diskon.'.$request->kategori_pendaftar, 0);
            $dpp = config('ppdb.biaya.dpp');
            $dppSetelahDiskon = $dpp * (1 - $diskonPersen / 100);
            $spp = config('ppdb.biaya.spp_juli_2027');

            $pendaftar = PpdbRegistration::create([
                'nomor_pendaftaran' => $nomor,
                'gelombang' => $request->gelombang,
                'nama_siswa' => $request->nama_siswa,
                'nik' => $request->nik,
                'nisn' => $request->nisn,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'kategori_pendaftar' => $kategoriLabel,
                'asal_sekolah' => $request->asal_sekolah,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'nama_wali' => $request->nama_wali,
                'pekerjaan_wali' => $request->pekerjaan_wali,
                'penghasilan_wali' => $request->penghasilan_wali,
                'no_hp_wali' => $request->no_hp_wali,
                'ukuran_baju' => $request->ukuran_baju,
                'ukuran_celana' => $request->ukuran_celana,
                'ukuran_sepatu' => $request->ukuran_sepatu,
                'kelas_id' => $request->kelas_id,
                'foto' => $request->file('foto')->store('ppdb/foto', 'private'),
                'ijazah' => $request->file('ijazah')->store('ppdb/ijazah', 'private'),
                'rapor' => $request->file('rapor')->store('ppdb/rapor', 'private'),
                'status' => 'pending',
                'nominal_dpp' => $dppSetelahDiskon,
                'nominal_spp' => $spp,
                'diskon_persen' => $diskonPersen,
                'total_dibayar' => 0,
                'batas_pelunasan' => config('ppdb.biaya.batas_pelunasan'),
            ]);

            // Buat akun pengguna pendaftar jika email tersedia
            if ($request->email) {
                User::create([
                    'name' => $request->nama_siswa,
                    'email' => $request->email,
                    'password' => Hash::make(Str::random(24)),
                ]);
            }

            // Buat pembayaran DPP
            Pembayaran::create([
                'ppdb_registration_id' => $pendaftar->id,
                'jenis_pembayaran' => 'DPP',
                'nominal' => $dpp,
                'diskon_persen' => $diskonPersen,
                'nominal_dibayar' => 0,
                'status' => 'belum',
                'batas_pelunasan' => config('ppdb.biaya.batas_pelunasan'),
            ]);

            // Simpan bukti transfer ke pendaftaran jika ada
            if ($buktiTransfer) {
                $pendaftar->update(['bukti_transfer' => $buktiTransfer]);
            }

            // Hapus draft
            if ($draft) {
                $draft->delete();
            }
        });

        // Simpan nomor di session untuk halaman sukses
        $request->session()->put('ppdb.nomor_pendaftaran', $nomor);

        return redirect()->route('ppdb.sukses');
    }

    /* --------------------------------------------------------------- */
    /* SUKSES                                                          */
    /* --------------------------------------------------------------- */
    public function sukses(Request $request)
    {
        $nomor = $request->session()->get('ppdb.nomor_pendaftaran');
        $pendaftar = null;

        if ($nomor) {
            $pendaftar = PpdbRegistration::where('nomor_pendaftaran', $nomor)->first();
        }

        return view('ppdb.sukses', compact('pendaftar', 'nomor'));
    }

    /* --------------------------------------------------------------- */
    /* CEK STATUS                                                      */
    /* --------------------------------------------------------------- */
    public function cekStatusForm()
    {
        return view('ppdb.status');
    }

    public function cekStatus(Request $request)
    {
        $request->validate([
            'nomor_pendaftaran' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'date'],
        ]);

        $pendaftar = PpdbRegistration::where('nomor_pendaftaran', $request->nomor_pendaftaran)
            ->where('tanggal_lahir', $request->tanggal_lahir)
            ->first();

        if (! $pendaftar) {
            return back()->withErrors([
                'nomor_pendaftaran' => 'Nomor pendaftaran dan tanggal lahir tidak cocok.',
            ])->withInput();
        }

        $request->session()->put('ppdb.cek.nomor', $pendaftar->nomor_pendaftaran);

        return redirect()->route('ppdb.status.result', $pendaftar->nomor_pendaftaran);
    }

    public function statusResult($nomor)
    {
        $pendaftar = PpdbRegistration::where('nomor_pendaftaran', $nomor)->firstOrFail();
        return view('ppdb.status_result', compact('pendaftar'));
    }

    /* --------------------------------------------------------------- */
    /* DOKUMEN CETAK                                                   */
    /* --------------------------------------------------------------- */
    public function kartu($nomorPendaftaran)
    {
        $pendaftar = PpdbRegistration::where('nomor_pendaftaran', $nomorPendaftaran)->firstOrFail();
        return view('ppdb.kartu', compact('pendaftar'));
    }

    public function kwitansi($nomorPendaftaran)
    {
        $pendaftar = PpdbRegistration::where('nomor_pendaftaran', $nomorPendaftaran)->firstOrFail();

        if ($pendaftar->status !== 'diterima') {
            abort(403, 'Kwitansi hanya dapat dicetak setelah status diterima.');
        }

        return view('ppdb.kwitansi', compact('pendaftar'));
    }

    /* --------------------------------------------------------------- */
    /* BERKAS (private disk)                                           */
    /* --------------------------------------------------------------- */
    public function berkas($file)
    {
        $path = 'ppdb/'.$file;

        if (! Storage::disk('private')->exists($path)) {
            abort(404);
        }

        // Cek apakah file milik pendaftar yang login (jika login) atau admin
        $user = Auth::user();
        if ($user && $user->isPpdbAdmin()) {
            return Storage::disk('private')->download($path);
        }

        if ($user) {
            $pendaftar = PpdbRegistration::where('email', $user->email)->first();
            if ($pendaftar && $this->isFileOwnedBy($pendaftar, $file)) {
                return Storage::disk('private')->download($path);
            }
        }

        abort(403, 'Anda tidak berhak mengakses berkas ini.');
    }

    /* --------------------------------------------------------------- */
    /* HELPER                                                          */
    /* --------------------------------------------------------------- */
    protected function generateNomorPendaftaran($gelombang)
    {
        $year = now()->year;
        $prefix = 'PPDB-'.$year.'-';

        $last = PpdbRegistration::where('nomor_pendaftaran', 'like', $prefix.'%')
            ->orderByDesc('nomor_pendaftaran')
            ->value('nomor_pendaftaran');

        $next = 1;
        if ($last) {
            $lastPart = (int) Str::after($last, $prefix);
            $next = $lastPart + 1;
        }

        return $prefix.str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    protected function nikToDate($nik)
    {
        if (! preg_match('/^\d{16}$/', $nik)) {
            return null;
        }

        $day = (int) substr($nik, 6, 2);
        $month = (int) substr($nik, 8, 2);
        $year2 = (int) substr($nik, 10, 2);

        // Perempuan: hari ditambah 40
        $isFemale = $day > 40;
        if ($isFemale) {
            $day -= 40;
        }

        // Coba century 1900 dan 2000
        foreach ([1900, 2000] as $century) {
            $year = $century + $year2;
            if (checkdate($month, $day, $year)) {
                return Carbon::create($year, $month, $day);
            }
        }

        return null;
    }

    protected function isFileOwnedBy(PpdbRegistration $pendaftar, $file)
    {
        $files = [
            $pendaftar->foto,
            $pendaftar->ijazah,
            $pendaftar->rapor,
            $pendaftar->bukti_transfer,
        ];

        foreach ($files as $f) {
            if ($f && basename($f) === $file) {
                return true;
            }
        }

        return false;
    }
}
