@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">✏️ Edit Movie</h2>

    <form method="POST" action="{{ route('movies.update', $movie->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input class="form-control" name="title" value="{{ $movie->title }}" required>
        </div>

        <div class="mb-3">
            <label>Genre</label>
            <input class="form-control" name="genre" value="{{ $movie->genre }}" required>
        </div>

        <div class="mb-3">
            <label>Director</label>
            <input class="form-control" name="director" value="{{ $movie->director }}" required>
        </div>

        <div class="mb-3">
            <label>Release Date</label>
            <input class="form-control" type="date" name="release_date" value="{{ $movie->release_date }}" required>
        </div>

        <div class="mb-3">
            <label>Duration</label>
            <input class="form-control" type="number" name="duration_minutes" value="{{ $movie->duration_minutes }}" required>
        </div>

        <div class="mb-3">
            <label>Rating</label>
            <input class="form-control" type="number" step="0.1" name="rating" value="{{ $movie->rating }}">
        </div>

        <div class="mb-3">
            <label>Showtimes</label>
            <input class="form-control" name="showtimes" value="{{ $movie->showtimes }}">
        </div>

        <button class="btn btn-primary">Update Movie</button>
        <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>
@endsection
