@extends('layouts.app')

@section('title', 'Election Results')

@section('content')
<div class="container mt-4">
    <h2>Election Results</h2>

    @foreach($results as $position)
        <div class="card mt-4">
            <div class="card-header">
                <strong>{{ $position->name }}</strong>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($position->candidates as $candidate)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $candidate->user->name }} ({{ $candidate->symbol ?? 'No Symbol' }})
                            <span class="badge bg-primary rounded-pill">
                                {{ $candidate->votes_count }} votes
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection
