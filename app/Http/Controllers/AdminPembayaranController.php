<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PpdbRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('pendaftar')->latest()->paginate(10);
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('pendaftar');
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('admin.pembayaran.edit', compact('pembayaran'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'nominal' => ['required', 'numeric', 'min:0'],
            'diskon_persen' => ['required', 'numeric', 'min:0', 'max:100'],
            'nominal_dibayar' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:belum,partial,lunas'],
            'batas_pelunasan' => ['required', 'date'],
        ]);

        $data = $request->only([
            'nominal', 'diskon_persen', 'nominal_dibayar', 'status', 'batas_pelunasan',
        ]);

        if ($request->hasFile('bukti_transfer')) {
            if ($pembayaran->bukti_transfer) {
                Storage::disk('private')->delete($pembayaran->bukti_transfer);
            }
            $data['bukti_transfer'] = $request->file('bukti_transfer')->store('ppdb/bukti_transfer', 'private');
        }

        $pembayaran->update($data);

        return redirect()->route('admin.pembayaran.show', $pembayaran)->with('success', 'Data pembayaran diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        if ($pembayaran->bukti_transfer) {
            Storage::disk('private')->delete($pembayaran->bukti_transfer);
        }
        $pembayaran->delete();
        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran dihapus.');
    }

    public function bayar(Request $request, PpdbRegistration $pendaftar)
    {
        $request->validate([
            'nominal' => ['required', 'numeric', 'min:0'],
            'jenis_pembayaran' => ['required', 'string', 'max:50'],
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $bukti = $request->file('bukti_transfer')->store('ppdb/bukti_transfer', 'private');

        $pembayaran = Pembayaran::create([
            'ppdb_registration_id' => $pendaftar->id,
            'jenis_pembayaran' => $request->jenis_pembayaran,
            'nominal' => $request->nominal,
            'diskon_persen' => 0,
            'nominal_dibayar' => $request->nominal,
            'status' => 'lunas',
            'bukti_transfer' => $bukti,
            'batas_pelunasan' => config('ppdb.biaya.batas_pelunasan'),
        ]);

        $pendaftar->update(['pembayaran_id' => $pembayaran->id]);

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }
}
