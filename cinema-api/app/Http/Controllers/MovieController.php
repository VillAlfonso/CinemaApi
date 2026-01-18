<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * GET /api/movies
     * List movies with pagination, search, and filtering.
     */
    public function index(Request $request)
    {
        $query = Movie::query();

        // Filter by genre: /api/movies?genre=Sci-Fi
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        // Search by title or description: /api/movies?search=inception
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Optional filter by active status: /api/movies?is_active=1
        if ($request->has('is_active')) {
            $isActive = filter_var($request->is_active, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
            if (!is_null($isActive)) {
                $query->where('is_active', $isActive);
            }
        }

        // Pagination: /api/movies?page=1&per_page=10
        $perPage = $request->input('per_page', 10);

        $movies = $query->orderBy('created_at', 'desc')
                        ->paginate($perPage)
                        ->appends($request->query());

        return response()->json($movies, 200);
    }

    /**
     * POST /api/movies
     * Create a new movie.
     */
    public function store(Request $request)
    {
        $validated = $this->validateMovie($request);

        $movie = Movie::create($validated);

        return response()->json($movie, 201); // 201 Created
    }

    /**
     * GET /api/movies/{id}
     * Retrieve specific movie details.
     */
    public function show($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'message' => 'Movie not found',
            ], 404);
        }

        return response()->json($movie, 200);
    }

    /**
     * PUT /api/movies/{id}
     * Update an existing movie.
     */
    public function update(Request $request, $id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'message' => 'Movie not found',
            ], 404);
        }

        // For PUT, allow partial updates, so use "sometimes"
        $validated = $this->validateMovie($request, isUpdate: true);

        $movie->update($validated);

        return response()->json($movie, 200);
    }

    /**
     * DELETE /api/movies/{id}
     * Delete a movie.
     */
    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'message' => 'Movie not found',
            ], 404);
        }

        $movie->delete();

        return response()->json([
            'message' => 'Movie deleted successfully',
        ], 200);
    }

    /**
     * Shared validation logic.
     *
     * $isUpdate = false  → all required fields are enforced
     * $isUpdate = true   → fields are optional ("sometimes") for partial updates
     */
    protected function validateMovie(Request $request, bool $isUpdate = false): array
    {
        // When updating, we use "sometimes" to allow partial updates
        $requiredOrSometimes = $isUpdate ? 'sometimes' : 'required';

        // Regex for showtimes: "14:00, 17:00, 20:00"
        $showtimesRegex = '/^([01]\d|2[0-3]):[0-5]\d(,\s*([01]\d|2[0-3]):[0-5]\d)*$/';

        return $request->validate([
            'title'            => [$requiredOrSometimes, 'string', 'max:255'],
            'genre'            => [$requiredOrSometimes, 'string', 'max:255'],
            'description'      => ['sometimes', 'nullable', 'string'],
            'director'         => [$requiredOrSometimes, 'string', 'max:255'],
            'release_date'     => [$requiredOrSometimes, 'date'],
            'duration_minutes' => [$requiredOrSometimes, 'integer', 'min:1'],
            'rating'           => ['sometimes', 'numeric', 'min:0', 'max:5'],
            'showtimes'        => ['sometimes', 'nullable', "regex:$showtimesRegex"],
            'is_active'        => ['sometimes', 'boolean'],
        ]);
    }
}
