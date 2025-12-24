<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::with('user')->withCount('products');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('kontak', 'like', "%{$search}%");
            });
        }

        $umkms = $query->latest()->paginate(10);

        return view('admin.umkm.index', compact('umkms'));
    }

    public function create()
    {
        return view('admin.umkm.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:20',
            'email_usaha' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'umkm_owner',
        ]);

        // Handle logo upload
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        // Create UMKM
        $user->umkm()->create([
            'nama_usaha' => $validated['nama_usaha'],
            'alamat' => $validated['alamat'],
            'kontak' => $validated['kontak'],
            'email' => $validated['email_usaha'],
            'deskripsi' => $validated['deskripsi'],
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil ditambahkan!');
    }

    public function show(Umkm $umkm)
    {
        $umkm->load(['user', 'products.images', 'products.categories']);
        return view('admin.umkm.show', compact('umkm'));
    }

    public function edit(Umkm $umkm)
    {
        $umkm->load('user');
        return view('admin.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($umkm->user_id)],
            'password' => 'nullable|min:8|confirmed',
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:20',
            'email_usaha' => 'nullable|email',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Update user
        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $umkm->user->update($userData);

        // Handle logo upload
        $umkmData = [
            'nama_usaha' => $validated['nama_usaha'],
            'alamat' => $validated['alamat'],
            'kontak' => $validated['kontak'],
            'email' => $validated['email_usaha'],
            'deskripsi' => $validated['deskripsi'],
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $umkmData['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $umkm->update($umkmData);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil diperbarui!');
    }

    public function destroy(Umkm $umkm)
    {
        // Delete logo
        if ($umkm->logo) {
            Storage::disk('public')->delete($umkm->logo);
        }

        // Delete user (will cascade to UMKM and products)
        $umkm->user->delete();

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil dihapus!');
    }
}
