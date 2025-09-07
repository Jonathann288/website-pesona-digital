<?php

namespace App\Http\Controllers;

use App\Models\CarouselKabupaten;
use Illuminate\Http\Request;

class CarouselKabupatenController extends Controller
{
    public function index()
    {
        $carousels = CarouselKabupaten::all();
        return view('admin.carouselkabupaten', compact('carousels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $imagePath = $request->file('image')->store('carousels', 'public');


        CarouselKabupaten::create([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $imagePath,
        ]);

        return redirect()->route('carouselKabupaten.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $carousel = CarouselKabupaten::findOrFail($id);

        $carousel->title = $request->title;
        $carousel->description = $request->description;
        $carousel->link = $request->link;

        if ($request->hasFile('image')) {
            if ($carousel->image && file_exists(storage_path('app/public/' . $carousel->image))) {
                unlink(storage_path('app/public/' . $carousel->image));
            }

            $path = $request->file('image')->store('carousel', 'public');
            $carousel->image = $path;
        }

        $carousel->save();

        return redirect()->route('carouselKabupaten.index')->with('success', 'Data berhasil diupdate!');
    }



    public function destroy($id)
    {
        $carousel = CarouselKabupaten::findOrFail($id);
        $carousel->delete();

        return redirect()->route('carouselKabupaten.index')->with('success', 'Data berhasil dihapus!');
    }
}
