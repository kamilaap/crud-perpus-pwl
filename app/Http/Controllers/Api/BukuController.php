<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data'    => Buku::with('kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'kd_buku'      => 'required|unique:buku,kd_buku|max:10',
            'judul_buku'   => 'required|string|max:150',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($v->fails()) {
            return response()->json(['success' => false, 'errors' => $v->errors()], 422);
        }

        $data = $request->only(['kd_buku', 'judul_buku', 'tahun_terbit', 'kd_kategori']);
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = $request->kd_buku . '_' . time() . '.' . $file->extension();
            $file->move(public_path('foto_buku'), $nama);
            $data['foto'] = $nama;
        }

        $buku = Buku::create($data);
        return response()->json(['success' => true, 'message' => 'Buku ditambahkan', 'data' => $buku], 201);
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['success' => false, 'message' => 'Buku tidak ditemukan'], 404);
        }

        $v = Validator::make($request->all(), [
            'judul_buku'   => 'sometimes|required|string|max:150',
            'tahun_terbit' => 'sometimes|required|digits:4',
            'kd_kategori'  => 'sometimes|required|exists:kategori,kd_kategori',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($v->fails()) {
            return response()->json(['success' => false, 'errors' => $v->errors()], 422);
        }

        $data = $request->only(['judul_buku', 'tahun_terbit', 'kd_kategori']);
        if ($request->hasFile('foto')) {
            if ($buku->foto && file_exists(public_path('foto_buku/' . $buku->foto))) {
                unlink(public_path('foto_buku/' . $buku->foto));
            }
            $file = $request->file('foto');
            $nama = $id . '_' . time() . '.' . $file->extension();
            $file->move(public_path('foto_buku'), $nama);
            $data['foto'] = $nama;
        }

        $buku->update($data);
        return response()->json(['success' => true, 'message' => 'Buku diubah', 'data' => $buku->fresh()]);
    }

    public function destroy($id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['success' => false, 'message' => 'Buku tidak ditemukan'], 404);
        }
        if ($buku->foto && file_exists(public_path('foto_buku/' . $buku->foto))) {
            unlink(public_path('foto_buku/' . $buku->foto));
        }
        $buku->delete();
        return response()->json(['success' => true, 'message' => 'Buku dihapus']);
    }
}