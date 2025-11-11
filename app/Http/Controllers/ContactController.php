<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
public function index()
{
    $contact = Auth::user()->contact; // ambil kontak milik user login
    return view('contact', compact('contact'));
}


    public function store(Request $request)
    {
        $request->validate([
            'whatsapp' => 'nullable|string',
            'instagram' => 'nullable|string',
            'twitter' => 'nullable|string',
            'tiktok' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'github' => 'nullable|string',
        ]);

        Contact::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['whatsapp', 'instagram', 'twitter', 'tiktok', 'linkedin', 'github'])
        );

        return redirect()->route('contact.index')->with('success', 'Contact berhasil disimpan!');
    }
}
