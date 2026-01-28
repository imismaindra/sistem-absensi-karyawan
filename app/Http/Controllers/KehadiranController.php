<?php

namespace App\Http\Controllers;

use App\Http\Requests\KehadiranStoreRequest;
use App\Http\Requests\KehadiranUpdateRequest;
use App\Http\Resources\KehadiranResource;
use App\Models\Kehadiran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Kehadiran::query()->with('karyawan');

        if ($request->filled('karyawan_id')) {
            $query->where('karyawan_id', $request->input('karyawan_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('shift')) {
            $query->where('shift', $request->input('shift'));
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->input('lokasi'));
        }

        if ($request->filled('device')) {
            $query->where('device', $request->input('device'));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->input('tanggal'));
        }

        if ($request->filled('tanggal_from')) {
            $query->whereDate('tanggal', '>=', $request->input('tanggal_from'));
        }

        if ($request->filled('tanggal_to')) {
            $query->whereDate('tanggal', '<=', $request->input('tanggal_to'));
        }

        return response()->json(
            KehadiranResource::collection($query->paginate())
        );
    }

    public function store(KehadiranStoreRequest $request): JsonResponse
    {
        $payload = $request->validated();
        $payload['status'] = $payload['status'] ?? Kehadiran::STATUS_HADIR;

        $kehadiran = Kehadiran::create($payload);

        return response()->json(new KehadiranResource($kehadiran), 201);
    }

    public function show(Kehadiran $kehadiran): JsonResponse
    {
        $kehadiran->load('karyawan');

        return response()->json(new KehadiranResource($kehadiran));
    }

    public function update(KehadiranUpdateRequest $request, Kehadiran $kehadiran): JsonResponse
    {
        $kehadiran->update($request->validated());

        return response()->json(new KehadiranResource($kehadiran));
    }

    public function destroy(Kehadiran $kehadiran): JsonResponse
    {
        $kehadiran->delete();

        return response()->json(null, 204);
    }
}
