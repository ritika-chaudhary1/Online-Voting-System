@extends('layouts.admin')

@section('title', 'Positions')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">All Positions</h2>

    <a href="{{ route('admin.positions.create') }}" class="btn btn-primary mb-3">Add New Position</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Position Name</th>
                <th>Description</th>

                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($positions as $position)
                <tr>
                    <td>{{ $position->id }}</td>
                    <td>{{ $position->name }}</td>
                    <td>{{ $position->description }}</td>

                    <td>
                        <a href="{{ route('admin.positions.show', $position->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('admin.positions.edit', $position->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.positions.destroy', $position->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this?')">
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
