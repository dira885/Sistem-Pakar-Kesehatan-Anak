<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Aturan;
use App\Models\User;
use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $gejalas   = Gejala::orderBy('kode')->get();
        $penyakits = Penyakit::orderBy('kode')->get();
        $aturans   = Aturan::with(['penyakit', 'gejalas'])->orderBy('kode')->get();
        $users     = User::latest()->get();
        $riwayats  = Riwayat::with(['user', 'penyakit'])->latest()->take(15)->get();

        return view('admin.dashboard', compact('gejalas', 'penyakits', 'aturans', 'users', 'riwayats'));
    }

    // --- KELOLA GEJALA DINAMIS ---
    public function storeGejala(Request $request)
    {
        $request->validate([
            'kode'     => 'required|unique:gejalas,kode',
            'nama'     => 'required|string',
            'kategori' => 'required|string',
            'bobot'    => 'required|integer|min:1|max:5',
        ]);

        Gejala::create([
            'kode'         => strtoupper($request->kode),
            'nama'         => $request->nama,
            'kategori'     => $request->kategori,
            'bobot'        => $request->bobot,
            'is_validated' => false, // Menunggu validasi Pakar/Dokter[cite: 6]
        ]);

        return back()->with('success', 'Gejala baru berhasil ditambahkan & dikirim ke Pakar untuk validasi klinis.');
    }

    public function destroyGejala(int $id)
    {
        Gejala::findOrFail($id)->delete();
        return back()->with('success', 'Gejala berhasil dihapus.');
    }

    // --- KELOLA PENYAKIT & SOLUSI AWAL ---
    public function storePenyakit(Request $request)
    {
        $request->validate([
            'kode'   => 'required|unique:penyakits,kode',
            'nama'   => 'required|string',
            'solusi' => 'required|string',
        ]);

        Penyakit::create([
            'kode'      => strtoupper($request->kode),
            'nama'      => $request->nama,
            'solusi'    => $request->solusi,
            'deskripsi' => $request->deskripsi ?? 'Kondisi medis pediatri pada sistem pakar.',
        ]);

        return back()->with('success', 'Data kondisi penyakit berhasil ditambahkan.');
    }

    public function destroyPenyakit(int $id)
    {
        Penyakit::findOrFail($id)->delete();
        return back()->with('success', 'Data penyakit berhasil dihapus.');
    }

    // --- KELOLA ATURAN FORWARD CHAINING ---
    public function storeAturan(Request $request)
    {
        $request->validate([
            'kode'        => 'required|unique:aturans,kode',
            'penyakit_id' => 'required|exists:penyakits,id',
            'gejala_ids'  => 'required|array|min:1',
        ]);

        $aturan = Aturan::create([
            'kode'            => strtoupper($request->kode),
            'penyakit_id'     => $request->penyakit_id,
            'status_validasi' => 'menunggu', // Menunggu validasi medis Pakar[cite: 6]
        ]);

        $aturan->gejalas()->sync($request->gejala_ids);

        return back()->with('success', 'Aturan Forward Chaining baru berhasil dibuat & menunggu validasi Pakar.');
    }

    public function destroyAturan(int $id)
    {
        $aturan = Aturan::findOrFail($id);
        $aturan->gejalas()->detach();
        $aturan->delete();
        return back()->with('success', 'Aturan berhasil dihapus.');
    }

    // --- KELOLA PENGGUNA & ROLE ---
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:user,admin,pakar',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', 'Akun pengguna baru berhasil dibuat.');
    }
}
