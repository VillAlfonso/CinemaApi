@extends('layouts.app')

@section('content')

<div class="container">
    <h2>{{ $movie->title }}</h2>

    <p><strong>Genre:</strong> {{ $movie->genre }}</p>
    <p><strong>Director:</strong> {{ $movie->director }}</p>
    <p><strong>Release Date:</strong> {{ $movie->release_date }}</p>
    <p><strong>Duration:</strong> {{ $movie->duration_minutes }} minutes</p>

    <p><strong>Showtimes:</strong>
        @foreach(explode(',', $movie->showtimes) as $time)
            <span class="badge bg-info text-dark">{{ trim($time) }}</span>
        @endforeach
    </p>

    <a href="{{ route('movies.index') }}" class="btn btn-secondary">Back</a>
</div>

@endsection
