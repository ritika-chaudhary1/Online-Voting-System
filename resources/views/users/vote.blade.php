{{-- @extends('layouts.app')

@section('title', 'Cast Your Vote')
<h1>This is the Vote Page</h1>
@section('content')
    <div class="container mt-4">
        <h2>Cast Your Vote</h2>

        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        @if($voter)
            <form action="{{ route('vote.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="voter_id" value="{{ $voter->id }}">

                @foreach($positions as $position)
                    <div class="mb-4">
                        <h5>{{ $position->name }}</h5>
                        @foreach($position->candidates as $candidate)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="position_votes[{{ $position->id }}]"
                                       value="{{ $candidate->id }}" id="candidate-{{ $candidate->id }}">
                                <label class="form-check-label" for="candidate-{{ $candidate->id }}">
                                    {{ $candidate->user->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endforeach

                <button type="submit" class="btn btn-primary">Submit Vote</button>
            </form>
        @else
            <div class="alert alert-warning">
                You are not registered as a voter.
            </div>
        @endif
    </div>
@endsection --}}



@extends('layouts.app')

@section('title', 'Cast Your Vote')

@section('content')
<div class="container mt-4">
    <h2>Cast Your Vote</h2>

    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @if($voter)
        <form action="{{ route('vote.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="voter_id" value="{{ $voter->id }}">

            @forelse($positions as $position)
                <div class="mb-4">
                    <h5 class="mb-2">{{ $position->name }}</h5>

                    @forelse($position->candidates as $candidate)
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                   name="position_votes[{{ $position->id }}]"
                                   value="{{ $candidate->id }}"
                                   id="candidate-{{ $candidate->id }}">

                            <label class="form-check-label" for="candidate-{{ $candidate->id }}">
                                {{ $candidate->user->name ?? 'Unnamed' }}
                            </label>
                        </div>
                    @empty
                        <p>No candidates for this position.</p>
                    @endforelse
                </div>
            @empty
                <p>No positions available for voting.</p>
            @endforelse

            <button type="submit" class="btn btn-primary">Submit Vote</button>
        </form>
    @else
        <div class="alert alert-warning">
            You are not registered as a voter.
        </div>
    @endif
</div>
@endsection


