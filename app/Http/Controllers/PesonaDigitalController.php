<?php

namespace App\Http\Controllers;

use App\Models\PesonaDigital;
use Illuminate\Http\Request;

class PesonaDigitalController extends Controller
{
    // halaman depan (publik)
    public function index()
    {
        $data = PesonaDigital::all();
        return view('pesonaDigital', compact('data'));
    }

    // halaman admin
    public function adminIndex()
    {
        $data = PesonaDigital::all();
        return view('admin.PesonadigitalAdmin', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        PesonaDigital::create([
            'description' => $request->description,
        ]);

        return redirect()->route('PesonadigitalAdmin')->with('success', 'Data berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $pesona = PesonaDigital::findOrFail($id);
        $pesona->delete();

        return redirect()->route('PesonadigitalAdmin')->with('success', 'Data berhasil dihapus');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string|max:65535', // batas aman text
        ]);

        $pesona = PesonaDigital::findOrFail($id);
        $pesona->update([
            'description' => $request->description,
        ]);

        return redirect()->route('PesonadigitalAdmin')->with('success', 'Data berhasil diupdate');
    }

}
