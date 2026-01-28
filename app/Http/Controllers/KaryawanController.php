<?php

namespace App\Http\Controllers;

use App\Http\Resources\KaryawanResource;
use App\Models\Karyawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            KaryawanResource::collection(Karyawan::query()->paginate())
        );
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->only([
            'user_id',
            'nama',
            'alamat',
            'telepon',
            'email',
            'jabatan',
        ]);

        $karyawan = Karyawan::create($payload);

        return response()->json(new KaryawanResource($karyawan), 201);
    }

    public function show(Karyawan $karyawan): JsonResponse
    {
        return response()->json(new KaryawanResource($karyawan));
    }

    public function update(Request $request, Karyawan $karyawan): JsonResponse
    {
        $payload = $request->only([
            'user_id',
            'nama',
            'alamat',
            'telepon',
            'email',
            'jabatan',
        ]);

        $karyawan->update($payload);

        return response()->json(new KaryawanResource($karyawan));
    }

    public function destroy(Karyawan $karyawan): JsonResponse
    {
        $karyawan->delete();

        return response()->json(null, 204);
    }
}
