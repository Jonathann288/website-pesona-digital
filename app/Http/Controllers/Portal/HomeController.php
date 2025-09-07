<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\CarouselBeranda;
use App\Models\CarouselKabupaten;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function showHome()
    {
        $carouselsKab = CarouselKabupaten::all();
        $carouselsBeranda = CarouselBeranda::all();

        return view('index', compact('carouselsKab', 'carouselsBeranda'));
    }
}
