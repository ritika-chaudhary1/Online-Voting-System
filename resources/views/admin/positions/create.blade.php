@extends('layouts.admin')

@section('title', 'Create Position')

@section('content')
<div class="container mt-4">
    <h2>Add New Position</h2>

     @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif 

    <form action="{{ route('admin.positions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Position Name</label>
             <input type="text" name="name" class="form-control" required>
        </div>

 <div class="mb-3">
    <label for="description" class="form-label">Description (optional)</label>
    <textarea name="description" class="form-control"></textarea>
</div>


        <button type="submit" class="btn btn-success">Create</button>
        <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
