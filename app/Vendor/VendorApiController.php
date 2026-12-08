<?php

namespace App\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class VendorApiController extends Controller
{
    public function index(): JsonResponse
    {
        $vendors = Vendor::orderBy('id', 'desc')->get();

        return response()->json([
            'data' => $vendors,
        ], 200);
    }

    public function show(Vendor $vendor): JsonResponse
    {
        return response()->json([
            'data' => $vendor,
        ], 200);
    }

    public function store(VendorRequest $request): JsonResponse
    {
        $vendor = Vendor::create($request->validated());

        return response()->json([
            'message' => 'Vendor berhasil ditambahkan.',
            'data' => $vendor,
        ], 201);
    }

    public function update(VendorRequest $request, Vendor $vendor): JsonResponse
    {
        $vendor->update($request->validated());

        return response()->json([
            'message' => 'Data vendor berhasil diperbarui.',
            'data' => $vendor,
        ], 200);
    }

    public function destroy(Vendor $vendor): JsonResponse
    {
        $vendor->delete();

        return response()->json([
            'message' => 'Vendor berhasil dihapus.',
        ], 200);
    }
}
