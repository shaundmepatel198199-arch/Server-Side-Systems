<?php

namespace App\Http\Controllers;

use App\Models\Director;
use Illuminate\Http\Request;
use App\Http\Requests\DirectorStoreRequest;

class DirectorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('admin')->except(['index', 'show']);
    }


    public function index()
    {
        $directors = Director::latest()->get();
        return view('directors.index', compact('directors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('directors.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(DirectorStoreRequest $request)
    {
        Director::create($request->validated());
        
        return redirect()->route('directors.index')
                         ->with('success', 'Director created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Director $director)
    {
        $director->load('movies'); // 预加载关联的电影
        return view('directors.show', compact('director'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Director $director)
    {
        return view('directors.edit', compact('director'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DirectorStoreRequest $request, Director $director)
    {
        $director->update($request->validated());
        
        return redirect()->route('directors.index')
                         ->with('success', 'Director updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Director $director)
    {
        $director->delete();
        
        return redirect()->route('directors.index')
                         ->with('success', 'Director deleted successfully.');
    }
}
