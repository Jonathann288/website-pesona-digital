<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesonaDigital extends Model
{
    
    use HasFactory;

    protected $table = 'pesonadigital';
    protected $fillable = ['description'];
}
