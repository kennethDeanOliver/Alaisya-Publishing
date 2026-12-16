<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contacts() {
        $contacts = Contact::all();
        return view('contacts', compact('contacts'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_unless(
            $request->user()?->isAdmin(),
            403,
            'Hanya admin yang dapat menambahkan kontak.'
        );

        $validated = $request->validate([
            'organization' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:5000',
        ]);

        Contact::create($validated);

        return back()->with('success', 'Kontak berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        abort_unless(
            $request->user()?->isAdmin(),
            403,
            'Hanya admin yang dapat mengubah kontak.'
        );

        $validated = $request->validate([
            'organization' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'description' => 'nullable|string|max:5000',
        ]);

        $contact->update($validated);

        return back()->with('success', 'Kontak berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Contact $contact)
    {
        abort_unless(
            $request->user()?->isAdmin(),
            403,
            'Hanya admin yang dapat menghapus kontak.'
        );

        $contact->delete();

        return back()->with('success', 'Kontak berhasil dihapus.');
    }
}
