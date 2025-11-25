@extends('layouts.admin')

@section('title', 'Add New Voter')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Add New Voter</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.voters.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Name *</label>
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="student_id" class="form-label">Student ID *</label>
            <input type="text" class="form-control" name="student_id" value="{{ old('student_id') }}" required>
        </div>

        <div class="mb-3">
            <label for="class" class="form-label">Class *</label>
            <input type="text" class="form-control" name="class" value="{{ old('class') }}" required>
        </div>

        <div class="mb-3">
            <label for="section" class="form-label">Section</label>
            <input type="text" class="form-control" name="section" value="{{ old('section') }}">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password *</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password *</label>
            <input type="password" class="form-control" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn btn-success">Add Voter</button>
        <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
