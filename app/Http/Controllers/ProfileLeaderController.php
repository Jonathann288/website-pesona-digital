<?php

namespace App\Http\Controllers;

use App\Models\ProfileLeader;
use App\Models\RiwayatJabatan;
use Illuminate\Http\Request;

class ProfileLeaderController extends Controller
{
    // ==========================
    // HALAMAN PUBLIK
    // ==========================

    // Gubernur
    public function showGubernur()
    {
        // Ambil gubernur dengan riwayat jabatan
        $gubernur = ProfileLeader::with('riwayatJabatans')
            ->where('status', 'Gubernur')
            ->first();

        return view('profilGubernur', compact('gubernur'));
    }

    // Wakil Gubernur
    public function showWagub()
    {
        $wagub = ProfileLeader::with('riwayatJabatans')
            ->where('status', 'Wakil Gubernur')
            ->first();

        return view('profilWagub', compact('wagub'));
    }

    // Sekretaris Daerah
    public function showSekda()
    {
        $sekda = ProfileLeader::with('riwayatJabatans')
            ->where('status', 'Sekretaris Daerah')
            ->first();

        return view('profilSekda', compact('sekda'));
    }

    // ==========================
    // HALAMAN ADMIN
    // ==========================

    // Tampilkan semua profile leader
    public function index()
    {
        $profileleader = ProfileLeader::with('riwayatJabatans')->get();
        return view('admin.profileleader', compact('profileleader'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'biografi' => 'required|string',
            'status' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'riwayats' => 'nullable|array',
            'riwayats.*' => 'nullable|string|max:255',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profileleaders', 'public');
        }

        $profile = ProfileLeader::create([
            'name' => $request->name,
            'biografi' => $request->biografi,
            'status' => $request->status,
            'image' => $imagePath,
        ]);

        if ($request->riwayats) {
            foreach ($request->riwayats as $jabatan) {
                if ($jabatan) {
                    $profile->riwayatJabatans()->create([
                        'jabatan' => $jabatan,
                    ]);
                }
            }
        }

        return redirect()->route('profileLeader.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $profile = ProfileLeader::findOrFail($id);
        return view('admin.profileleader.edit', compact('profile'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'biografi' => 'required|string',
            'status' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        $profile = ProfileLeader::findOrFail($id);

        $data = $request->only(['name', 'biografi', 'status']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('profileleaders', 'public');
        }

        $profile->update($data);

        return redirect()->route('profileLeader.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    // Hapus data
    public function destroy($id)
    {
        $profile = ProfileLeader::findOrFail($id);
        $profile->delete();

        return redirect()->route('profileLeader.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
