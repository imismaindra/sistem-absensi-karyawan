<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property \App\Models\Kehadiran $resource
 */
class KehadiranResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'karyawan_id' => $this->karyawan_id,
            'tanggal' => $this->tanggal?->toDateString(),
            'check_in_at' => $this->check_in_at?->toDateTimeString(),
            'check_out_at' => $this->check_out_at?->toDateTimeString(),
            'status' => $this->status,
            'shift' => $this->shift,
            'lokasi' => $this->lokasi,
            'device' => $this->device,
            'keterangan' => $this->keterangan,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
            'karyawan' => $this->whenLoaded('karyawan', fn () => new KaryawanResource($this->karyawan)),
        ];
    }
}
