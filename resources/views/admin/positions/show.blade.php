@extends('layouts.admin')

@section('title', 'Position Details')

@section('content')
<div class="container mt-4">
    <h2>Position Details</h2>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $position->name }}</h5>
            <h5 class="card-title">{{ $position->description}}</h5>

            <a href="{{ route('admin.positions.edit', $position->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
