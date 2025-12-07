<?php

namespace App\Http\Controllers;

use App\Models\Actor; 
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ActorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('actors.index', [
            'actors' => Actor::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('actors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);

        Actor::create($validated);

        return redirect()->route('actors.index')
            ->with('status', 'Actor created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Actor $actor): View
    {
        return view('actors.edit', ['actor' => $actor]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Actor $actor): RedirectResponse
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);

        $actor->update($validated);

        return redirect()->route('actors.index')
            ->with('status', 'Actor updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Actor $actor): RedirectResponse
    {
        try {
            $actor->delete();
            return redirect()->route('actors.index')
                ->with('status', 'Actor deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('actors.index')
                ->with('status', 'ERROR: Cannot delete Actor. Associated movies may exist.');
        }
    }
}
