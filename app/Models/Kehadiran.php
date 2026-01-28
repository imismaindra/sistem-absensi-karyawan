<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kehadiran extends Model
{
    /** @use HasFactory<\Database\Factories\KehadiranFactory> */
    use HasFactory;

    public const STATUS_HADIR = 'hadir';
    public const STATUS_IZIN = 'izin';
    public const STATUS_SAKIT = 'sakit';
    public const STATUS_ALPHA = 'alpha';
    public const STATUS_CUTI = 'cuti';

    public const STATUSES = [
        self::STATUS_HADIR,
        self::STATUS_IZIN,
        self::STATUS_SAKIT,
        self::STATUS_ALPHA,
        self::STATUS_CUTI,
    ];

    protected $table = 'kehadiran';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'karyawan_id',
        'tanggal',
        'check_in_at',
        'check_out_at',
        'status',
        'shift',
        'lokasi',
        'device',
        'keterangan',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'date',
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_HADIR,
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}
