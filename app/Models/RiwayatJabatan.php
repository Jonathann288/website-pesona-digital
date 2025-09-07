<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatJabatan extends Model
{
    use HasFactory;

    protected $table = 'riwayatjabatan';
    protected $fillable = [
        'profile_id',
        'jabatan',
    ];

    public function profileLeader()
    {
        return $this->belongsTo(ProfileLeader::class, 'profile_id');
    }
}
