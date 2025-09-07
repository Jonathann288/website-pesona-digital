<?php

namespace App\Http\Controllers;

use App\Models\CarouselBeranda;
use Illuminate\Http\Request;

class CarouselBerandaController extends Controller
{
    public function index()
    {
        $carouselsBeranda = CarouselBeranda::all();
        return view('admin.beranda', compact('carouselsBeranda'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'required|string',
        ]);


        CarouselBeranda::create([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
        ]);

        return redirect()->route('carouselBeranda.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'required|string',
        ]);

        $carouselsBeranda = CarouselBeranda::findOrFail($id);

        // Update teks
        $carouselsBeranda->title = $request->title;
        $carouselsBeranda->description = $request->description;
        $carouselsBeranda->link = $request->link;

        $carouselsBeranda->save();
        return redirect()->route('carouselBeranda.index')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $carouselsBeranda = CarouselBeranda::findOrFail($id);
        $carouselsBeranda->delete();

        return redirect()->route('carouselBeranda.index')->with('success', 'Data berhasil dihapus!');
    }
}
