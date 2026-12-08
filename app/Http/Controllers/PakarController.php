<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Aturan;
use App\Models\Penyakit;
use Illuminate\Http\Request;

class PakarController extends Controller
{
    public function dashboard()
    {
        $gejalas   = Gejala::orderBy('is_validated')->orderBy('kode')->get();
        $aturans   = Aturan::with(['penyakit', 'gejalas'])->orderByRaw("FIELD(status_validasi, 'menunggu', 'revisi', 'disetujui')")->get();
        $penyakits = Penyakit::orderBy('kode')->get();

        return view('pakar.dashboard', compact('gejalas', 'aturans', 'penyakits'));
    }

    public function validasiGejala(Request $request, int $id)
    {
        $gejala = Gejala::findOrFail($id);
        $gejala->update([
            'is_validated' => $request->action === 'setujui',
            'bobot'        => $request->bobot ?? $gejala->bobot,
        ]);

        return back()->with('success', "Status klinis gejala {$gejala->kode} berhasil diperbarui.");
    }

    public function validasiAturan(Request $request, int $id)
    {
        $request->validate([
            'status_validasi' => 'required|in:disetujui,revisi',
            'catatan_pakar'   => 'nullable|string',
        ]);

        $aturan = Aturan::findOrFail($id);
        $aturan->update([
            'status_validasi' => $request->status_validasi,
            'catatan_pakar'   => $request->catatan_pakar,
        ]);

        if ($request->filled('solusi_medis') && $aturan->penyakit) {
            $aturan->penyakit->update(['solusi' => $request->solusi_medis]);
        }

        return back()->with('success', "Aturan {$aturan->kode} telah diperbarui status validasinya.");
    }
}
