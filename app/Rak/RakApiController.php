<?php

namespace App\Rak;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class RakApiController extends Controller
{
    public function index(): JsonResponse
    {
        $raks = Rak::orderBy('kode', 'asc')->get();

        return response()->json([
            'data' => $raks,
        ], 200);
    }

    public function show(Rak $rak): JsonResponse
    {
        return response()->json([
            'data' => $rak,
        ], 200);
    }

    public function store(RakRequest $request): JsonResponse
    {
        $rak = Rak::create($request->validated());

        return response()->json([
            'message' => 'Rak berhasil ditambahkan.',
            'data' => $rak,
        ], 201);
    }

    public function update(RakRequest $request, Rak $rak): JsonResponse
    {
        $rak->update($request->validated());

        return response()->json([
            'message' => 'Data rak berhasil diperbarui.',
            'data' => $rak,
        ], 200);
    }

    public function destroy(Rak $rak): JsonResponse
    {
        $rak->delete();

        return response()->json([
            'message' => 'Rak berhasil dihapus.',
        ], 200);
    }
}
