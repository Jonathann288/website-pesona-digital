<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataOPD extends Model
{
    use HasFactory;
    protected $table = 'dataopd';

    protected $fillable = [
        'OPD',
        'category',
        'status',
        'link',
        'image'];
}