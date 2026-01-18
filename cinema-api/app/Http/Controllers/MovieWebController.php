<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieWebController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query();

        // SEARCH
        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%")
                  ->orWhere('genre', 'LIKE', "%{$request->search}%")
                  ->orWhere('director', 'LIKE', "%{$request->search}%");
        }

        // FILTER BY GENRE
        if ($request->genre) {
            $query->where('genre', $request->genre);
        }

        // FILTER BY ACTIVE
        if ($request->active !== null) {
            $query->where('is_active', $request->active);
        }

        // SORTING
        if ($request->sort) {
            $query->orderBy($request->sort, $request->direction ?? 'asc');
        }

        // PAGINATION
        $movies = $query->paginate(10);

        // DISTINCT GENRES FOR FILTER DROPDOWN
        $genres = Movie::select('genre')->distinct()->pluck('genre');

        return view('movies.index', compact('movies', 'genres'));
    }

    public function create()
    {
        return view('movies.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        "title" => "required|string",
        "genre" => "required|string",
        "director" => "required|string",
        "release_date" => "required|date",
        "duration_minutes" => "required|numeric|min:1",

        "description" => "nullable|string",
        "rating" => "nullable|numeric|min:0|max:5",
        "showtimes" => "nullable|string",
        "is_active" => "nullable|boolean",
    ]);

    Movie::create($validated);

    return redirect()
        ->route('movies.index')
        ->with('success', 'Movie added successfully!');
}




    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        $movie->update($request->all());

        return redirect()->route('movies.index')->with('success', 'Movie updated successfully!');
    }

    public function destroy($id)
    {
        Movie::findOrFail($id)->delete();
        return redirect()->route('movies.index')->with('success', 'Movie deleted.');
    }

    // EXTRA FEATURE – TRASH
    public function trash()
    {
        $movies = Movie::onlyTrashed()->paginate(10);
        return view('movies.trash', compact('movies'));
    }

    // RESTORE MOVIE
    public function restore($id)
    {
        Movie::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('movies.trash')->with('success', 'Movie restored!');
    }
}
