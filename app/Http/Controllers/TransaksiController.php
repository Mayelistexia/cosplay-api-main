<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // TAMPIL SEMUA TRANSAKSI
    public function index()
    {
        $transaksi = Transaksi::with(['pelanggan', 'produk'])->get();
        return response()->json($transaksi, 200);
    }

    // SIMPAN TRANSAKSI BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'produk_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'required|string'
        ]);

        $transaksi = Transaksi::create($validated);

        return response()->json([
            'message' => 'Transaksi berhasil dibuat',
            'data' => $transaksi
        ], 201);
    }

    // DETAIL TRANSAKSI
    public function show(string $id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'produk'])->find($id);

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        return response()->json($transaksi);
    }

    // UPDATE TRANSAKSI
    public function update(Request $request, string $id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'pelanggan_id' => 'sometimes|exists:pelanggans,id',
            'produk_id' => 'sometimes|exists:products,id',
            'jumlah' => 'sometimes|integer|min:1',
            'total_harga' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|string'
        ]);

        $transaksi->update($validated);

        return response()->json([
            'message' => 'Transaksi berhasil diperbarui',
            'data' => $transaksi
        ]);
    }

    // HAPUS TRANSAKSI
    public function destroy(string $id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $transaksi->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }
}
