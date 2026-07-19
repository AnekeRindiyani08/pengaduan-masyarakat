<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    /**
     * Menampilkan form pengaduan
     */
    public function create()
    {
        return view('pengaduan.create');
    }

    /**
     * Menyimpan data pengaduan
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'nik'             => 'required|digits:16',
            'nama'            => 'required|max:100',
            'email'           => 'required|email',
            'no_hp'           => 'required|max:15',
            'kategori'        => 'required',
            'judul'           => 'required|max:255',
            'isi_pengaduan'   => 'required',
            'foto'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Membuat nomor pengaduan otomatis
        $jumlah = Pengaduan::count() + 1;
        $nomorPengaduan = 'PGD' . str_pad($jumlah, 5, '0', STR_PAD_LEFT);

        // Upload foto
        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $namaFoto = $request->file('foto')->store('pengaduan', 'public');
        }

        // Simpan ke database
        Pengaduan::create([
            'nomor_pengaduan' => $nomorPengaduan,
            'nik'             => $request->nik,
            'nama'            => $request->nama,
            'email'           => $request->email,
            'no_hp'           => $request->no_hp,
            'kategori'        => $request->kategori,
            'judul'           => $request->judul,
            'isi_pengaduan'   => $request->isi_pengaduan,
            'foto'            => $namaFoto,
            'status'          => 'Menunggu'
        ]);

        return redirect('/pengaduan/create')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    /**
     * Halaman lacak pengaduan
     */
    public function lacak(Request $request)
    {
        $pengaduans = collect();

        if ($request->filled('nik')) {
            $pengaduans = Pengaduan::where('nik', $request->nik)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('pengaduan.lacak', compact('pengaduans'));
    }
}