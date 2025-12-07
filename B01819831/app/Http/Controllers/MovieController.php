<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Director;
use App\Models\Actor;
use App\Http\Requests\MovieStoreRequest; 
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\MovieUpdateRequest;   

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $director_id = $request->input('director');
        
        $query = Movie::query();
    
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%')
                  ->orWhere('summary', 'like', '%' . $search . '%');
        }
    
        if ($director_id) {
            $query->where('director_id', $director_id);
        }
        
        $movies = $query->with(['director', 'actors'])
                        ->latest()
                        ->get();
        
        $directors = \App\Models\Director::all(); 
    
        return view('movies.index', compact('movies', 'search', 'director_id', 'directors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $directors = Director::all();
        $actors = Actor::all();
        
        return view('movies.create', compact('directors', 'actors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MovieStoreRequest $request)
    {
    
        $validatedData = $request->validated();
        
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('public/posters');
            
            $validatedData['poster_path'] = str_replace('public/', '', $posterPath); 
        }
        
        $movie = Movie::create($validatedData);
    
        if (isset($validatedData['actors'])) {
            $movie->actors()->attach($validatedData['actors']);
        }
    
        return redirect()->route('movies.index')->with('success', '电影创建成功！');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        $movie->load(['director', 'actors', 'reviews.user']); 
        
        $averageRating = $movie->reviews->avg('rating');
    
        return view('movies.show', compact('movie', 'averageRating'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        $directors = Director::all();
        $actors = Actor::all();
    
        return view('movies.edit', compact('movie', 'directors', 'actors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MovieUpdateRequest $request, Movie $movie)
    {
        $validatedData = $request->validated();
        
        if ($request->hasFile('poster')) {
            if ($movie->poster_path) {
                Storage::disk('public')->delete($movie->poster_path);
            }
            
            $posterPath = $request->file('poster')->store('public/posters');
            $validatedData['poster_path'] = str_replace('public/', '', $posterPath);
        }
        
        $movie->update($validatedData);
    
        $movie->actors()->sync($validatedData['actors'] ?? []);
    
        return redirect()->route('movies.index')->with('success', '电影更新成功！');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        if ($movie->poster_path) {
            Storage::disk('public')->delete($movie->poster_path);
        }
        

        $movie->delete(); 

        return redirect()->route('movies.index')->with('success', '电影删除成功！');
    }
}
