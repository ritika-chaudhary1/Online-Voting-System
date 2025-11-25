 @extends('layouts.admin')

@section('title', 'Manage Voters')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Voters List</h1>

    {{-- //Display success or error messages  --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Search form --}}
    {{-- <form method="GET" action="{{ route('admin.voters.index') }}" class="mb-3 d-flex">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Search voters by name or student ID">
        <button class="btn btn-primary" type="submit">Search</button>
        <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary ms-2">Reset</a>
    </form>  --}}

    {{-- Add new voter button --}}
    <a href="{{ route('admin.voters.create') }}" class="btn btn-success mb-3">Add New Voter</a>

    {{-- Voters table --}}
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Student ID</th>
                <th>Class</th>
                <th>Has Voted?</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($voters as $voter)
            <tr>
                <td>{{ $voters->firstItem() + $loop->index }}</td>
                <td>{{ $voter->user->name ?? 'N/A' }}</td>
                <td>{{ $voter->student_id }}</td>
                <td>{{ $voter->class }}</td>
                <td>
                    @if($voter->is_voted)
                        <span class="badge bg-success">Yes</span>
                    @else
                        <span class="badge bg-warning text-dark">No</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.voters.show', $voter->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.voters.edit', $voter->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('admin.voters.destroy', $voter->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this voter?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No voters found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination links --}}
    <div class="d-flex justify-content-center">
        {{ $voters->withQueryString()->links() }}
    </div>
</div>
@endsection 
