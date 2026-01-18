@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">🎬 Movie Management Dashboard</h2>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- SEARCH + FILTER ROW --}}
    <form method="GET" class="row mb-4 g-2">

        <div class="col-md-3">
            <input type="text" name="search" placeholder="Search title, genre, director..." class="form-control" value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <select name="genre" class="form-control">
                <option value="">All Genres</option>
                @foreach ($genres as $g)
                    <option value="{{ $g }}" {{ request('genre') == $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="active" class="form-control">
                <option value="">Active Status</option>
                <option value="1" {{ request('active')==="1" ? 'selected':'' }}>Active</option>
                <option value="0" {{ request('active')==="0" ? 'selected':'' }}>Inactive</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="sort" class="form-control">
                <option value="">Sort By</option>
                <option value="release_date">Release Date</option>
                <option value="rating">Rating</option>
                <option value="duration_minutes">Duration</option>
            </select>
        </div>

        <div class="col-md-1">
            <button class="btn btn-primary w-100">Go</button>
        </div>

    </form>

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('movies.create') }}" class="btn btn-success">➕ Add New Movie</a>
        <a href="{{ route('movies.trash') }}" class="btn btn-secondary">🗑️ Trash Bin</a>
    </div>

    {{-- TABLE --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="text-center">
                <th>Title</th>
                <th>Genre</th>
                <th>Rating</th>
                <th>Release Date</th>
                <th>Showtimes</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($movies as $movie)
                <tr class="text-center">
                    <td>{{ $movie->title }}</td>
                    <td>{{ $movie->genre }}</td>
                    <td>{{ $movie->rating }}</td>
                    <td>{{ $movie->release_date }}</td>
                    <td>
                        @foreach(explode(',', $movie->showtimes) as $time)
                            <span class="badge bg-info text-dark">{{ trim($time) }}</span>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('movies.edit',$movie->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form method="POST" action="{{ route('movies.destroy',$movie->id) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">Delete</button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No movies found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $movies->links() }}
    </div>

</div>
@endsection
