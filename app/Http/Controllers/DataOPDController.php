<?php

namespace App\Http\Controllers;

use App\Models\DataOPD;
use Illuminate\Http\Request;

class DataOPDController extends Controller
{
    public function index()
    {
        $opd = DataOPD::all();
        return view('admin.dataOPDAdmin', compact('opd'));
    }

    public function showOPD()
    {
        $opd = DataOPD::all();
        return view('dataOPD', compact('opd'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'OPD' => 'required|string|max:255',
            'category' => 'required|string|in:Sekretariat,Dinas,Badan,Inspektorat',
            'link' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = $request->only(['OPD', 'category', 'link']);

        // status otomatis
        $data['status'] = $request->filled('link') ? 'Situs aktif' : 'Situs belum ada';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('OPD', 'public');
        }

        DataOPD::create($data);

        return redirect()->route('dataOPDAdmin')->with('success', 'data OPD berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'OPD' => 'required|string|max:255',
            'category' => 'required|string|in:Sekretariat,Dinas,Badan,Inspektorat',
            'link' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $opd = DataOPD::findOrFail($id);

        $data = $request->only(['OPD', 'category', 'link']);

        // status otomatis sesuai perubahan link
        $data['status'] = $request->filled('link') ? 'Situs aktif' : 'Situs belum ada';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('OPD', 'public');
        }

        $opd->update($data);

        return redirect()->route('dataOPDAdmin')->with('success', 'Data OPD berhasil diperbarui');
    }

    public function destroy($id)
    {
        $opd = DataOPD::findOrFail($id);
        $opd->delete();

        return redirect()->route('dataOPDAdmin')->with('success', 'Data berhasil dihapus');
    }
}
