<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'nama_pasien',
        'alamat',
        'no_telepon',
        'hospital_id'
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
