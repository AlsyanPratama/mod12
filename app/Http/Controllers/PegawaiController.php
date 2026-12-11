<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // tampilkan halaman utama + data pegawai
    public function index()
    {
        $employees = Pegawai::all();
        return view('home', ['employees' => $employees]);
    }

    // simpan pegawai baru ke db
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji'   => 'required|numeric|min:0',
        ]);

        Pegawai::create($validated);

        return redirect('/')->with('success', 'Data berhasil ditambahkan!');
    }

    // tampilkan halaman tambah pegawai
    public function createView()
    {
        return view('create');
    }
}