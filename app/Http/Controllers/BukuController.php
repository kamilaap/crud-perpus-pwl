<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;

class BukuController extends Controller
{
    public function index()
    {
        $title = 'Data Buku';
        $slug  = 'buku';
        $dataBuku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
                        ->select('buku.*', 'kategori.nama_kategori')
                        ->get();
        return view('buku.index', compact('title', 'slug', 'dataBuku'));
    }

    public function create()
    {
        $title = 'Tambah Data Buku';
        $slug  = 'buku';
        $dataKategori = Kategori::all();
        return view('buku.create', compact('title', 'slug', 'dataKategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_buku'      => 'required|unique:buku,kd_buku|max:10',
            'judul_buku'   => 'required|max:150',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = $request->kd_buku . '_' . time() . '.' . $file->extension();
            $file->move(public_path('foto_buku'), $namaFoto);
        }

        Buku::insert([
            'kd_buku'      => $request->kd_buku,
            'judul_buku'   => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori'  => $request->kd_kategori,
            'foto'         => $namaFoto,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
        return redirect('/buku');
    }

    public function edit($id)
    {
        $title = 'Perbarui Data Buku';
        $slug  = 'buku';
        $dataBuku = Buku::where('kd_buku', $id)->first();
        $dataKategori = Kategori::all();
        return view('buku.update', compact('title', 'slug', 'dataBuku', 'dataKategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku'   => 'required|max:150',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $buku = Buku::where('kd_buku', $id)->first();
        $data = [
            'judul_buku'   => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori'  => $request->kd_kategori,
            'updated_at'   => now(),
        ];

        if ($request->hasFile('foto')) {
            if ($buku->foto && file_exists(public_path('foto_buku/' . $buku->foto))) {
                unlink(public_path('foto_buku/' . $buku->foto));
            }
            $file = $request->file('foto');
            $namaFoto = $id . '_' . time() . '.' . $file->extension();
            $file->move(public_path('foto_buku'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        Buku::where('kd_buku', $id)->update($data);
        return redirect('/buku');
    }

    public function destroy($id)
    {
        $buku = Buku::where('kd_buku', $id)->first();
        if ($buku && $buku->foto && file_exists(public_path('foto_buku/' . $buku->foto))) {
            unlink(public_path('foto_buku/' . $buku->foto));
        }
        Buku::where('kd_buku', $id)->delete();
        return redirect('/buku');
    }
}