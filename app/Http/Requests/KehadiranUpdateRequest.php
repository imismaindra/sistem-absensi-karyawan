<?php

namespace App\Http\Requests;

use App\Models\Kehadiran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KehadiranUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'karyawan_id' => ['sometimes', 'uuid', 'exists:karyawan,id'],
            'tanggal' => ['sometimes', 'date'],
            'check_in_at' => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date', 'after_or_equal:check_in_at'],
            'status' => ['sometimes', 'string', Rule::in(Kehadiran::STATUSES)],
            'shift' => ['nullable', 'string', 'max:50'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'device' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $kehadiran = $this->route('kehadiran');
            $karyawanId = $this->input('karyawan_id', $kehadiran?->karyawan_id);
            $tanggal = $this->input('tanggal', $kehadiran?->tanggal);

            if (!$karyawanId || !$tanggal) {
                return;
            }

            $exists = Kehadiran::query()
                ->where('karyawan_id', $karyawanId)
                ->where('tanggal', $tanggal)
                ->when($kehadiran, fn ($query) => $query->whereKeyNot($kehadiran->getKey()))
                ->exists();

            if ($exists) {
                $validator->errors()->add('tanggal', 'Karyawan sudah memiliki kehadiran pada tanggal tersebut.');
            }
        });
    }
}
