<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilProvinsi extends Model
{
    use HasFactory;

    protected $table = 'profilprovinsi';

    protected $fillable = [
        'title',
        'description',
        'link',
        'image',
    ];
}
