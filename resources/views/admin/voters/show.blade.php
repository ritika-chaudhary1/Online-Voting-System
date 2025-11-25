@extends('layouts.admin')

@section('title', 'Voter Details')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Voter Details</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $voter->user->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $voter->user->email ?? 'N/A' }}</p>
            <p><strong>Student ID:</strong> {{ $voter->student_id }}</p>
            <p><strong>Class:</strong> {{ $voter->class }}</p>
            <p><strong>Section:</strong> {{ $voter->section ?? 'N/A' }}</p>
            <p><strong>Has Voted:</strong> 
                @if($voter->is_voted)
                    <span class="badge bg-success">Yes</span>
                @else
                    <span class="badge bg-warning text-dark">No</span>
                @endif
            </p>
        </div>
    </div>

    <a href="{{ route('admin.voters.index') }}" class="btn btn-primary mt-3">Back to List</a>
</div>
@endsection
