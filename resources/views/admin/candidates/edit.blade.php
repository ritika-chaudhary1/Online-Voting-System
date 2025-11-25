{{-- @extends('layouts.admin')

@section('title', 'Edit Candidate')

@section('content')
<div class="container mt-4">
    <h2>Edit Candidate</h2>

    <form action="{{ route('admin.candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">User</label>
            <select name="user_id" class="form-select" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $candidate->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Position</label>
            <select name="position_id" class="form-select" required>
                @foreach($positions as $position)
                    <option value="{{ $position->id }}" {{ $candidate->position_id == $position->id ? 'selected' : '' }}>
                        {{ $position->name }}
                    </option>
                @endforeach
            </select>
        </div>



        @if($candidate->photo)
    <div class="mb-3">
        <label class="form-label d-block">Current Photo</label>
        <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Candidate Photo" width="120">
    </div>
@endif
       <div class="mb-3">
        <label class="form-label">Candidate Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>

       
         @if ($candidate->symbol)
    <div class="mb-3">
        <label class="form-label">Current Symbol:</label><br>
        <img src="{{ asset('storage/' . $candidate->symbol) }}" alt="Symbol Image" width="100">
    </div>
@endif
 <div class="mb-3">
            <label class="form-label">Symbol</label>
            <input type="text" name="symbol" class="form-control" accept="image/*">
        </div> 

      



       

        <div class="mb-3">
            <label class="form-label">Manifesto</label>
            <textarea name="manifesto" class="form-control" rows="4">{{ $candidate->manifesto }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection --}}


@extends('layouts.app')

@section('title', 'Edit Candidate')

@section('content')
<div class="container mt-4">
    <h2>Edit Candidate</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- User Select -->
        <div class="mb-3">
            <label for="user_id" class="form-label">Candidate User</label>
            <select name="user_id" id="user_id" class="form-select" required>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ $candidate->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Position Select -->
        <div class="mb-3">
            <label for="position_id" class="form-label">Position</label>
            <select name="position_id" id="position_id" class="form-select" required>
                @foreach ($positions as $position)
                    <option value="{{ $position->id }}" {{ $candidate->position_id == $position->id ? 'selected' : '' }}>
                        {{ $position->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Manifesto -->
        <div class="mb-3">
            <label for="manifesto" class="form-label">Manifesto</label>
            <textarea name="manifesto" id="manifesto" class="form-control">{{ $candidate->manifesto }}</textarea>
        </div>

       <!-- Show Current Symbol -->
@if ($candidate->symbol)
    <div class="mb-3">
        <label class="form-label">Current Symbol:</label><br>
        <img src="{{ asset('storage/' . $candidate->symbol) }}" alt="Symbol Image" width="120" class="border rounded">
    </div>
@endif

<!-- Upload new symbol -->
<div class="mb-3">
    <label for="symbol" class="form-label">Change Symbol</label>
    <input type="file" name="symbol" id="symbol" class="form-control" accept="image/*">
</div>

        <!-- Current Photo -->
        @if ($candidate->photo)
        <div class="mb-3">
            <label class="form-label">Current Candidate Photo</label><br>
            <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Candidate Photo" width="120" class="border rounded">
        </div>
        @endif

        <!-- Photo Upload -->
        <div class="mb-3">
            <label for="photo" class="form-label">Change Candidate Photo</label>
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Update Candidate</button>
        <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
