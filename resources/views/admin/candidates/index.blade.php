@extends('layouts.admin')

@section('title', 'All Candidates')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">All Candidates</h2>
    <a href="{{ route('admin.candidates.create') }}" class="btn btn-primary mb-3">Add Candidate</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Candidate Name</th>
                <th>Position</th>
                <th>Symbol</th>
                <th>Manifesto</th>
                <th>Photo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($candidates as $candidate)
            <tr>
                <td>{{ $candidate->id }}</td>
                <td>{{ $candidate->user->name }}</td>
                <td>{{ $candidate->position->name }}</td>
                  <td>
    @if($candidate->symbol)
        <img src="{{ asset('storage/' . $candidate->symbol) }}" alt="Symbol" width="60">
    @else
        N/A
    @endif
</td>

  <td>{{ $candidate->manifesto}}</td>
          <td>
        @if($candidate->photo)
            <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Candidate Photo" width="120">
        @else
            No photo
        @endif
    </td>
  

                <td>
                    <a href="{{ route('admin.candidates.show', $candidate->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.candidates.edit', $candidate->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.candidates.destroy', $candidate->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
