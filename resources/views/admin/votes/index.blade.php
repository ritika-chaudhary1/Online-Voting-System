{{-- {{-- @extends('layouts.admin')

@section('title', 'All Votes')

@section('content')
<div class="container mt-4">
    <h2>All Votes</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Voter</th>
                <th>Candidate</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($votes as $vote)
            <tr>
                <td>{{ $vote->id }}</td>
                <td>{{ $vote->voter->user->name ?? 'N/A' }}</td>
                <td>{{ $vote->candidate->user->name ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('admin.votes.show', $vote->id) }}" class="btn btn-info btn-sm">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $votes->links() }}
</div>
@endsection --}}



@extends('layouts.admin')

@section('title', 'All Votes')

@section('content')
<div class="container mt-4">
    <h2>All Votes</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Voter</th>
                <th>Candidate</th>
                <th>Position</th>
                <th>Voted At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($votes as $vote)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $vote->voter->user->name ?? 'N/A' }}</td>
                    <td>{{ $vote->candidate->user->name ?? 'N/A' }}</td>
                    <td>{{ $vote->position->name ?? 'N/A' }}</td>
                    <td>{{ $vote->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $votes->links() }}
</div>
@endsection
