@extends('layouts.admin')

@section('title', 'Edit Position')

@section('content')
<div class="container mt-4">
    <h2>Edit Position</h2>

    <form action="{{ route('admin.positions.update', $position->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Position Name</label>
<input type="text" name="name" value="{{ $position->name }}" class="form-control" required>

        </div>

        <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ $position->description }}</textarea>
</div>

            
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
