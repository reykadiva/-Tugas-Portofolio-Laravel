<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Store a new contact message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|min:2|max:255',
            'email'    => 'required|email|max:255',
            'category' => 'required|string|max:100',
            'subject'  => 'required|string|min:3|max:255',
            'message'  => 'required|string|min:10',
        ]);

        Contact::create($validated);

        return redirect()->route('contact')->with('success', 'Pesan Anda telah terkirim! Saya akan segera menghubungi Anda.');
    }
}
