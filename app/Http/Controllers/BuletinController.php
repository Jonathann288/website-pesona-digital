<?php

namespace App\Http\Controllers;

use App\Models\Buletin;
use Illuminate\Http\Request;

class BuletinController extends Controller
{

    public function index()
    {
        $buletins = Buletin::all();
        return view('admin.buletinAdmin', compact('buletins'));
    }
    public function showBuletin()
    {
        $buletins = Buletin::all();
        return view('buletin', compact('buletins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date', // ✅ validasi date
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = $request->only(['title', 'description', 'date']); // ✅ ambil date juga

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('buletin', 'public');
        }

        Buletin::create($data);

        return redirect()->route('buletinAdmin')->with('success', 'Buletin berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $buletins = Buletin::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date', // ✅ validasi date
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = $request->only(['title', 'description', 'date']); // ✅ ambil date juga

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('buletin', 'public');
        }

        $buletins->update($data);

        return redirect()->route('buletinAdmin')->with('success', 'Buletin berhasil diperbarui');
    }


    public function destroy($id)
    {
        $buletins = Buletin::findOrFail($id);
        $buletins->delete();

        return redirect()->route('buletinAdmin')->with('success', 'Data berhasil dihapus');
    }
}
