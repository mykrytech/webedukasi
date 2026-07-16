<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Setting;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::group('kontak')->pluck('value', 'key');

        return view('pages.kontak', compact('settings'));
    }

    public function store(ContactRequest $request)
    {
        Contact::create($request->validated());

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}
