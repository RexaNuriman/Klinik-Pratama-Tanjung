<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pasien',
        'poli',
        'dokter',
        'tanggal_kunjungan',
        'sesi',
        'nomor_antrian',
        'keluhan',
        'status',
        'cancellation_reason',
        'cancellation_note',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'cancelled_at'      => 'datetime',
        ];
    }
}