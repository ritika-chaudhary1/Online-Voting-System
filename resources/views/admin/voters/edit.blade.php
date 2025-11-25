@extends('layouts.admin')

@section('title', 'Edit Voter')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit Voter</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- <form action="{{ route('admin.voters.update', $voter->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Name *</label>
            <input type="text" class="form-control" name="name" value="{{ old('name', $voter->user->name ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" class="form-control" name="email" value="{{ old('email', $voter->user->email ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="class" class="form-label">Class *</label>
            <input type="text" class="form-control" name="class" value="{{ old('class', $voter->class) }}" required>
        </div>

        <div class="mb-3">
            <label for="section" class="form-label">Section</label>
            <input type="text" class="form-control" name="section" value="{{ old('section', $voter->section) }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Voter</button>
        <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary">Cancel</a>
    </form> --}}


    <form action="{{ route('admin.voters.update', $voter->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Name *</label>
        <input type="text" class="form-control" name="name" value="{{ old('name', $voter->user->name ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email *</label>
        <input type="email" class="form-control" name="email" value="{{ old('email', $voter->user->email ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label for="student_id" class="form-label">Student ID *</label>
        <input type="text" class="form-control" name="student_id" value="{{ old('student_id', $voter->student_id) }}" required>
    </div>

    <div class="mb-3">
        <label for="class" class="form-label">Class *</label>
        <input type="text" class="form-control" name="class" value="{{ old('class', $voter->class) }}" required>
    </div>

    <div class="mb-3">
        <label for="section" class="form-label">Section</label>
        <input type="text" class="form-control" name="section" value="{{ old('section', $voter->section) }}">
    </div>

    <button type="submit" class="btn btn-primary">Update Voter</button>
    <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary">Cancel</a>
</form>


</div>
@endsection
