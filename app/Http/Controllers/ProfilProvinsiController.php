<?php

namespace App\Http\Controllers;

use App\Models\ProfilProvinsi;
use Illuminate\Http\Request;

class ProfilProvinsiController extends Controller
{
    public function index()
    {
        $profiles = ProfilProvinsi::all();
        return view('admin.profilprovinsiAdmin', compact('profiles'));
    }


    public function showProfile()
    {
        $profiles = ProfilProvinsi::all();
        return view('profilProvinsi', compact('profiles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = $request->only(['title', 'description', 'link']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('profilprovinsi', 'public');
        }

        ProfilProvinsi::create($data);

        return redirect()->route('profilprovinsiAdmin')->with('success', 'Profil berhasil ditambahkan');
    }

    public function edit($id)
    {
        $profile = ProfilProvinsi::findOrFail($id);
        return response()->json($profile);
    }

    public function update(Request $request, $id)
    {
        $profile = ProfilProvinsi::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'link']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('profilprovinsi', 'public');
        }

        $profile->update($data);

        return redirect()->route('profilprovinsiAdmin')->with('success', 'Profil berhasil diperbarui');
    }

    public function destroy($id)
    {
        $profile = ProfilProvinsi::findOrFail($id);
        $profile->delete();

        return redirect()->route('profilprovinsiAdmin')->with('success', 'Profil berhasil dihapus');
    }
}
