<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileLeader extends Model
{
    use HasFactory;
    protected $table = 'profileleader';
    protected $fillable = [
        'image',
        'name',
        'biografi',
        'status',
    ];

    public function riwayatJabatans()
    {
        return $this->hasMany(RiwayatJabatan::class, 'profile_id');
    }

}
