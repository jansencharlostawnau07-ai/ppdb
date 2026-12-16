<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\PpdbRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;

class AdminPpdbController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (! $user->isPpdbAdmin()) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda tidak memiliki akses admin PPDB.'])->onlyInput('email');
            }

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Anda telah keluar.');
    }

    public function dashboard(Request $request)
    {
        $query = PpdbRegistration::with('kelas');

        $status = $request->query('status');
        if (in_array($status, config('ppdb.status'))) {
            $query->where('status', $status);
        }

        $search = $request->query('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pendaftaran', 'like', '%'.$search.'%')
                    ->orWhere('nama_siswa', 'like', '%'.$search.'%')
                    ->orWhere('nik', 'like', '%'.$search.'%');
            });
        }

        $pendaftar = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => PpdbRegistration::count(),
            'pending' => PpdbRegistration::pending()->count(),
            'diverifikasi' => PpdbRegistration::diverifikasi()->count(),
            'diterima' => PpdbRegistration::diterima()->count(),
            'ditolak' => PpdbRegistration::ditolak()->count(),
        ];

        return view('admin.dashboard', compact('pendaftar', 'stats', 'status', 'search'));
    }

    public function show(PpdbRegistration $pendaftar)
    {
        $pendaftar->load('kelas', 'pembayaran');
        return view('admin.show', compact('pendaftar'));
    }

    public function edit(PpdbRegistration $pendaftar)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $pendaftar->load('kelas');
        return view('admin.edit', compact('pendaftar', 'kelas'));
    }

    public function update(Request $request, PpdbRegistration $pendaftar)
    {
        $request->validate([
            'nama_siswa' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/', 'unique:ppdb_registrations,nik,'.$pendaftar->id],
            'nisn' => ['nullable', 'string', 'size:10', 'regex:/^\d{10}$/', 'unique:ppdb_registrations,nisn,'.$pendaftar->id],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'agama' => ['required', 'string', 'max:50'],
            'kategori_pendaftar' => ['required', 'in:Y,S,U'],
            'asal_sekolah' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email'],
            'nama_wali' => ['required', 'string', 'max:100'],
            'pekerjaan_wali' => ['required', 'string', 'max:100'],
            'penghasilan_wali' => ['required', 'string', 'max:100'],
            'no_hp_wali' => ['required', 'string', 'max:20'],
            'ukuran_baju' => ['required', 'string', 'max:10'],
            'ukuran_celana' => ['required', 'string', 'max:10'],
            'ukuran_sepatu' => ['required', 'string', 'max:10'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'status' => ['required', 'in:pending,diverifikasi,diterima,ditolak'],
        ]);

        $kategoriLabel = [
            'Y' => 'YPSB',
            'S' => 'Suster',
            'U' => 'Umum',
        ][$request->kategori_pendaftar];

        $diskonPersen = config('ppdb.diskon.'.$request->kategori_pendaftar, 0);
        $dpp = config('ppdb.biaya.dpp');
        $dppSetelahDiskon = $dpp * (1 - $diskonPersen / 100);

        $data = $request->except(['_token', '_method']);
        $data['kategori_pendaftar'] = $kategoriLabel;
        $data['nominal_dpp'] = $dppSetelahDiskon;
        $data['diskon_persen'] = $diskonPersen;

        if ($request->hasFile('foto')) {
            if ($pendaftar->foto) {
                Storage::disk('private')->delete($pendaftar->foto);
            }
            $data['foto'] = $request->file('foto')->store('ppdb/foto', 'private');
        }
        if ($request->hasFile('ijazah')) {
            if ($pendaftar->ijazah) {
                Storage::disk('private')->delete($pendaftar->ijazah);
            }
            $data['ijazah'] = $request->file('ijazah')->store('ppdb/ijazah', 'private');
        }
        if ($request->hasFile('rapor')) {
            if ($pendaftar->rapor) {
                Storage::disk('private')->delete($pendaftar->rapor);
            }
            $data['rapor'] = $request->file('rapor')->store('ppdb/rapor', 'private');
        }
        if ($request->hasFile('bukti_transfer')) {
            if ($pendaftar->bukti_transfer) {
                Storage::disk('private')->delete($pendaftar->bukti_transfer);
            }
            $data['bukti_transfer'] = $request->file('bukti_transfer')->store('ppdb/bukti_transfer', 'private');
        }

        if ($request->filled('status') && $request->status === 'diterima' && $pendaftar->status !== 'diterima') {
            $data['tanggal_verifikasi'] = now();
        }

        $pendaftar->update($data);

        return redirect()->route('admin.show', $pendaftar)->with('success', 'Data pendaftar berhasil diperbarui.');
    }

    public function status(Request $request, PpdbRegistration $pendaftar)
    {
        $request->validate([
            'status' => ['required', 'in:pending,diverifikasi,diterima,ditolak'],
        ]);

        $data = ['status' => $request->status];
        if ($request->status === 'diterima' && $pendaftar->status !== 'diterima') {
            $data['tanggal_verifikasi'] = now();
        }

        $pendaftar->update($data);

        return back()->with('success', 'Status pendaftar diubah menjadi '.$pendaftar->status.'.');
    }

    public function destroy(PpdbRegistration $pendaftar)
    {
        // Hapus berkas terkait
        foreach ([
            $pendaftar->foto,
            $pendaftar->ijazah,
            $pendaftar->rapor,
            $pendaftar->bukti_transfer,
        ] as $file) {
            if ($file) {
                Storage::disk('private')->delete($file);
            }
        }

        $pendaftar->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data pendaftar berhasil dihapus.');
    }

    public function kartu(PpdbRegistration $pendaftar)
    {
        return view('ppdb.kartu', compact('pendaftar'));
    }

    public function kwitansi(PpdbRegistration $pendaftar)
    {
        if ($pendaftar->status !== 'diterima') {
            abort(403, 'Kwitansi hanya dapat dicetak setelah status diterima.');
        }
        return view('ppdb.kwitansi', compact('pendaftar'));
    }

    public function export(Request $request)
    {
        $query = PpdbRegistration::with('kelas');

        $status = $request->query('status');
        if (in_array($status, config('ppdb.status'))) {
            $query->where('status', $status);
        }

        $pendaftar = $query->get();

        $writer = Writer::createFromFileObject(new \SplTempFileObject());
        $writer->insertOne([
            'Nomor Pendaftaran', 'Nama Siswa', 'NIK', 'NISN', 'Gelombang',
            'Kategori', 'Kelas', 'Status', 'Nominal DPP', 'Nominal SPP',
            'Total Dibayar', 'Tanggal Daftar',
        ]);

        foreach ($pendaftar as $p) {
            $writer->insertOne([
                $p->nomor_pendaftaran,
                $p->nama_siswa,
                $p->nik,
                $p->nisn,
                $p->gelombang,
                $p->kategori_pendaftar,
                $p->kelas ? $p->kelas->nama_kelas : '-',
                $p->status,
                $p->nominal_dpp,
                $p->nominal_spp,
                $p->total_dibayar,
                $p->created_at?->format('Y-m-d H:i:s'),
            ]);
        }

        $content = $writer->toString();

        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="ppdb-export-'.now()->format('Ymd-His').'.csv"');
    }
}
