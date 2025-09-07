<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarouselKabupaten extends Model
{
    use HasFactory;
    protected $table = 'carouselkabupaten';

    protected $fillable = [
        'title', 
        'description', 
        'link', 
        'image'];

}
