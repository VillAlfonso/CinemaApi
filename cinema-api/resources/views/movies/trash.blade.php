@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">🗑️ Trash Bin (Deleted Movies)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('movies.index') }}" class="btn btn-secondary mb-3">⬅ Back to Movies</a>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Title</th>
                <th>Deleted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($movies as $m)
            <tr>
                <td>{{ $m->title }}</td>
                <td>{{ $m->deleted_at }}</td>
                <td>
                    <form action="{{ route('movies.restore',$m->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success btn-sm">Restore</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3">Trash bin is empty.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $movies->links() }}

</div>
@endsection
