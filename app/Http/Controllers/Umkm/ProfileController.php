<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $umkm = auth()->user()->umkm;
        return view('umkm.profile.edit', compact('umkm'));
    }

    public function create()
    {
        if (auth()->user()->umkm) {
            return redirect()->route('umkm.dashboard');
        }
        return view('umkm.profile.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:20',
            'email' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        auth()->user()->umkm()->create([
            'nama_usaha' => $validated['nama_usaha'],
            'alamat' => $validated['alamat'],
            'kontak' => $validated['kontak'],
            'email' => $validated['email'],
            'deskripsi' => $validated['deskripsi'],
            'logo' => $logoPath,
        ]);

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Profil UMKM berhasil dibuat!');
    }

    public function update(Request $request)
    {
        $umkm = auth()->user()->umkm;

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:20',
            'email' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = [
            'nama_usaha' => $validated['nama_usaha'],
            'alamat' => $validated['alamat'],
            'kontak' => $validated['kontak'],
            'email' => $validated['email'],
            'deskripsi' => $validated['deskripsi'],
        ];

        if ($request->hasFile('logo')) {
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $umkm->update($data);

        return redirect()->route('umkm.profile.edit')
            ->with('success', 'Profil UMKM berhasil diperbarui!');
    }
}
