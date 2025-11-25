
@extends('layouts.admin')

@section('title', 'Create Candidate')

@section('content')
<div class="container mt-4">
    <h2>Add New Candidate</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.candidates.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">User</label>
            <select name="user_id" class="form-select" required>
                <option value="">-- Select User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Position</label>
            <select name="position_id" class="form-select" required>
                <option value="">-- Select Position --</option>
                @foreach($positions as $position)
                    <option value="{{ $position->id }}">{{ $position->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
        <label class="form-label">Candidate Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>

       
        <div class="mb-3">
    <label for="symbol" class="form-label">Symbol Image</label>
    <input type="file" class="form-control"  name="symbol" accept="image/*">
</div>

        


        <div class="mb-3">
            <label class="form-label">Manifesto</label>
            <textarea name="manifesto" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Create</button>
        <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
