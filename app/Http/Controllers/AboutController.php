<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AboutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $about = About::where('user_id', $user->id)->first();

        return view('about', [
            'title' => 'About Me',
            'about' => $about
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'bio' => 'required|string',
            'skills' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'linkedin' => 'nullable|url',
        ]);

        About::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['full_name', 'bio', 'skills', 'website', 'linkedin'])
        );

        return redirect()->route('about.index')->with('success', 'Profil berhasil disimpan!');
    }
}
