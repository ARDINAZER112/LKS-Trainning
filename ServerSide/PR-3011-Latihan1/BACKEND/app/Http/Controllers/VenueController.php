<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VenueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('venues', ['venues' => Venue::with('sections')->orderBy('name')->get(),]);
    }

    public function create() {
        return view('venue-form', ['venue' => new Venue]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $venue = Venue::create([
                'name' => $data['name'],
                'city' => $data['city'],
                'capacity' => collect($data['sections'])->sum('capacity'),
            ]);

        foreach ($data['sections'] as $s) {
            $venue->sections()->create([
                'name' => $s['name'],
                'capacity' => $s['capacity'],
            ]);
        }
    });
    return redirect('/venues')->with('success', 'Venue added successfully');
    }

    public function edit(Venue $venue) {
        $venue->load('sections');

        return view('venue-form', ['venue' => $venue]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Venue $venue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venue $venue)
    {
        $data = $this->validated($request);

        $keedIds = collect($data['sections'])->pluck('id')->filter()->map(fn($id) => (int) $id);
        $removedIds = $venue->sections()->whereNotIn('id', $keedIds)->pluck('id');

        $usedByTickets = $removedIds->isNotEmpty()
        && DB::table('concert_tickets')->whereIn('venue_section_id', $removedIds)->exists();

        if ($usedByTickets) {
            return back()->withInput()->withErrors([
                'sections' => 'Cannot remove section because it is used in concert tickets.',
            ]);
    }

    DB::transaction(function () use ($venue, $data, $removedIds) {
        $venue->sections()->whereIn('id', $removedIds)->delete();

        foreach ($data['sections'] as $s) {
            $attrs = ['name' => $s['name'], 'capacity' => $s['capacity']];

            $existing = !empty($s['id']) ? $venue->sections()->find($s['id']) : null;

            $existing ? $existing->update($attrs) : $venue->sections()->create($attrs);
        }

        $venue->update([
            'name' => $data['name'],
            'city' => $data['city'],
            'capacity' => collect($data['sections'])->sum('capacity'),
        ]);
        return redirect('/venues')->with('success', 'Venue updated successfully');
    });
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venue $venue)
    {
        if (DB::table('concerts')->where('venue_id', $venue->id)->exists()) {
            return redirect('/venues')->with('success', 'Venue deleted successfully');
        }
    }

    private function validated(Request $request): array{
        return $request->validate([
            'name'  => 'required|string|max:255',
            'city'  => 'required|string|max:255',
            'sections'  => 'required|array|max:1',
            'sections.*.id'  => 'required|integer',
            'sections.*.name'  => 'required|string|max:100',
        ]);
    }
}
