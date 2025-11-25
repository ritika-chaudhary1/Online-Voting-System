@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="container-fluid py-5">
    <div class="text-center mb-4">
        <h2 class="display-5">Welcome, {{ Auth::user()->name }}!</h2>
        <p class="lead">You are logged in as a voter. Use the buttons below to participate in the election.</p>
    </div>

    <div class="d-flex justify-content-center gap-4 flex-wrap">
      

        {{-- Cast Vote --}}
        <a href="{{ route('vote') }}" class="btn btn-primary btn-lg px-5">
            🗳️ Cast Vote
        </a>

        {{-- View Results (only if voted) --}}
        @if(Auth::user()->voter && Auth::user()->voter->is_voted)
            <a href="{{ route('users.result') }}" class="btn btn-success btn-lg px-5">
                📊 View Results
            </a>
        @endif

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger btn-lg px-5">🚪 Logout</button>
        </form>
    </div>
</div>
@endsection
