<?php

namespace App\Barang;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class BarangApiController extends Controller
{
    public function index(): JsonResponse
    {
        $barang = Barang::orderByDesc('kode_barang')->get();

        return response()->json([
            'data' => $barang,
        ], 200);
    }

    public function show(Barang $barang): JsonResponse
    {
        return response()->json([
            'data' => $barang,
        ], 200);
    }

    public function store(BarangRequest $request): JsonResponse
    {
        $barang = Barang::create($request->validated());

        return response()->json([
            'message' => 'Barang berhasil ditambahkan.',
            'data' => $barang,
        ], 201);
    }

    public function update(BarangRequest $request, Barang $barang): JsonResponse
    {
        $barang->update($request->validated());

        return response()->json([
            'message' => 'Barang berhasil diperbarui.',
            'data' => $barang,
        ], 200);
    }

    public function destroy(Barang $barang): JsonResponse
    {
        $barang->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus.',
        ], 200);
    }
}
