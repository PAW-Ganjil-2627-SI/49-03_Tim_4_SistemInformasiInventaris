<?php

namespace App\Kendaraan;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class KendaraanApiController extends Controller
{
    public function index(): JsonResponse
    {
        $kendaraan = Kendaraan::all();

        return response()->json([
            'data' => $kendaraan,
        ], 200);
    }

    public function show(Kendaraan $kendaraan): JsonResponse
    {
        return response()->json([
            'data' => $kendaraan,
        ], 200);
    }

    public function store(KendaraanRequest $request): JsonResponse
    {
        $kendaraan = Kendaraan::create($request->validated());

        return response()->json([
            'message' => 'Kendaraan berhasil ditambahkan.',
            'data' => $kendaraan,
        ], 201);
    }

    public function update(KendaraanRequest $request, Kendaraan $kendaraan): JsonResponse
    {
        $kendaraan->update($request->validated());

        return response()->json([
            'message' => 'Kendaraan berhasil diperbarui.',
            'data' => $kendaraan,
        ], 200);
    }

    public function destroy(Kendaraan $kendaraan): JsonResponse
    {
        $kendaraan->delete();

        return response()->json([
            'message' => 'Kendaraan berhasil dihapus.',
        ], 200);
    }
}
