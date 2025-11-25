@extends('layouts.admin')

@section('title', 'Candidate Details')

@section('content')
<div class="container mt-4">
    <h2>Candidate Details</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $candidate->user->name }}</p>
            <p><strong>Email:</strong> {{ $candidate->user->email }}</p>
            <p><strong>Position:</strong> {{ $candidate->position->name }}</p>
            {{-- <p><strong>Symbol:</strong> {{ $candidate->symbol }}</p> --}}
                <p><img src="{{ asset('storage/' . $candidate->symbol) }}" alt="Symbol" width="100"></p>

            <p><strong>Manifesto:</strong><br>{{ $candidate->manifesto }}</p>
            <p><img src="{{ asset('storage/' . $candidate->photo) }}" alt="Candidate Photo" width="120">
</p>
        </div>
    </div>

    <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
