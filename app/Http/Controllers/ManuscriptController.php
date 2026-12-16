<?php

namespace App\Http\Controllers;

use App\Models\Manuscript;
use Illuminate\Http\Request;

class ManuscriptController extends Controller
{
    public function publishing()
    {
        $manuscripts = Manuscript::all();
        return view('publishing', compact('manuscripts'));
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
        $validated = $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'title' => 'required|string',
            'category' => 'required|string',
            'message' => 'nullable|string',
            'manuscript' => 'required|file|mimes:pdf,doc,docx|max:20480',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $validated['manuscript'] = $request->file("manuscript")->store('documents', 'public');

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file("cover")->store('images', 'public');
        } else {
            $validated['cover'] = null;
        }

        $user = $request->user();

        Manuscript::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'email' => $user->email,
            'phone' => $validated['phone'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'manuscript' => $validated['manuscript'],
            'cover' => $validated['cover']
        ]);

        return back()->with('success', 'Naskah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Manuscript $manuscript)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Manuscript $manuscript)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Manuscript $manuscript)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Manuscript $manuscript)
    {
        //
    }
}
