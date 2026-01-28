<?php

namespace App\Http\Requests;

use App\Models\Kehadiran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KehadiranStoreRequest extends FormRequest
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
            'karyawan_id' => ['required', 'uuid', 'exists:karyawan,id'],
            'tanggal' => [
                'required',
                'date',
                Rule::unique('kehadiran', 'tanggal')->where(fn ($query) => $query->where('karyawan_id', $this->input('karyawan_id'))),
            ],
            'check_in_at' => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date', 'after_or_equal:check_in_at'],
            'status' => ['sometimes', 'string', Rule::in(Kehadiran::STATUSES)],
            'shift' => ['nullable', 'string', 'max:50'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'device' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
