<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function show()
    {
        $user = Auth::user();
        $about = About::where('user_id', $user->id)->first();
        $contact = Contact::where('user_id', $user->id)->first();

        return view('profile.show', [
            'title' => 'Profil Saya',
            'user' => $user,
            'about' => $about,
            'contact' => $contact,
        ]);
    }

    // Update data profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }


public function updatePhoto(Request $request)
{
    $request->validate([
        'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $user = Auth::user();

    // Hapus foto lama jika ada
    if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
        Storage::disk('public')->delete($user->profile_photo);
    }

    // Simpan foto baru ke folder storage/app/public/profile_photos
    $path = $request->file('profile_photo')->store('profile_photos', 'public');

    // Simpan path ke database
    $user->update(['profile_photo' => $path]);

    return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
}


}
