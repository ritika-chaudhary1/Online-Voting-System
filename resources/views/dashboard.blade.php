 {{-- @extends('layouts.app')

@section('title', 'Dashboard')

@section('content') 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    

<div class="container mt-4">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-md-3">
            <div class="list-group">
    @if(Auth::user()->role === 'user')
        <ul>
            <li class="nav-item">
                <a href="{{ route('userdashboard') }}" class="nav-link">Home</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('vote') }}" class="nav-link">Cast Vote</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('users.result') }}" class="nav-link">View Result</a>
            </li>
        </ul>
    @endif


                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">
                        Admin Dashboard
                    </a>
                    <a href="{{ route('admin.voters.index') }}" class="list-group-item list-group-item-action">
                        Voters
                    </a>
                    <a href="{{ route('admin.positions.index') }}" class="list-group-item list-group-item-action">
                        Positions
                    </a>
                    <a href="{{ route('admin.candidates.index') }}" class="list-group-item list-group-item-action">
                        Candidates
                    </a>
                    <a href="{{ route('vote') }}" class="list-group-item list-group-item-action">Vote Now</a>
                @endif

                
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-md-9">
            <div class="card shadow">
                <div class="card-body">
                    <h2>Welcome to the Dashboard</h2>
                    <p class="text-danger">You are logged in as <strong>{{ auth()->user()->role }}</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
@endsection --}}
