<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // TAMPIL SEMUA PELANGGAN
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return response()->json($pelanggan, 200);
    }

    // SIMPAN PELANGGAN BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pelanggans',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255'
        ]);

        $pelanggan = Pelanggan::create($validated);

        return response()->json([
            'message' => 'Pelanggan berhasil ditambahkan',
            'data' => $pelanggan
        ], 201);
    }

    // DETAIL PELANGGAN
    public function show(string $id)
    {
        $pelanggan = Pelanggan::find($id);

        if (!$pelanggan) {
            return response()->json(['message' => 'Pelanggan tidak ditemukan'], 404);
        }

        return response()->json($pelanggan);
    }

    // UPDATE DATA PELANGGAN
    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::find($id);

        if (!$pelanggan) {
            return response()->json(['message' => 'Pelanggan tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|string|max:100',
            'email' => 'sometimes|email|unique:pelanggans,email,' . $pelanggan->id,
            'no_telp' => 'sometimes|string|max:20',
            'alamat' => 'sometimes|string|max:255'
        ]);

        $pelanggan->update($validated);

        return response()->json([
            'message' => 'Pelanggan berhasil diperbarui',
            'data' => $pelanggan
        ]);
    }

    // HAPUS PELANGGAN
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::find($id);

        if (!$pelanggan) {
            return response()->json(['message' => 'Pelanggan tidak ditemukan'], 404);
        }

        $pelanggan->delete();
        return response()->json(['message' => 'Pelanggan berhasil dihapus']);
    }
}
