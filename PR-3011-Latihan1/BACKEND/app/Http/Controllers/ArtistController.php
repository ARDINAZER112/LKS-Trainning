<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ArtistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("artists", ['artists' => Artist::orderBy('id')->get()]);
    }

    public function create() {
        return view('artist-form', ['artist' => new Artist]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Artist::create($this->validated($request));

        return redirect('/artists')->with('success', 'Artist created successfully.');
    }

    public function edit(Artist $artist) {
        return view('artist-form', ['artist' => $artist]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Artist $artist)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Artist $artist)
    {
        $artist->update($this->validated($request, $artist));
        return redirect('/artists')->with('success', 'Artist updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Artist $artist)
    {
        $used = DB::table('concerts')
        ->where('main_artist_id', $artist->id)
        ->orWhere('opening_artists_id', $artist->id)
        ->exists();

        if ($used) {
            return redirect('/artists')
            ->withErrors(['delete' => 'Cannot delete artist because it is used in concerts.']);
        }

        $artist->delete();
    }

    private function validated(Request $request, Artist $artist = null): array {
        return $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'genre'     => ['required', 'string', 'max:100'],
            'code'      => ['required', 'string', 'max:15',  Rule::unique('artists', 'code')->ignore($artist?->id)],
            'photo_url' => ['nullable', 'url', 'max:255'],
        ]);
    }
}
