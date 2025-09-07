<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarouselBeranda extends Model
{
    use HasFactory;
    protected $table = 'carouselberanda';

    protected $fillable = [
        'title',
        'description',
        'link',
    ];
}
