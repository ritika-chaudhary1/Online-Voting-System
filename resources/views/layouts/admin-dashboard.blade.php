<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            display: flex;
            flex-direction: column;
        }
        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
        }
        .sidebar .nav-link:hover {
            background-color: #1a252f;
        }
        .topbar {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .main-content {
            flex: 1;
            overflow-y: auto;
        }
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-white mb-4">Voting<span class="text-info">System</span></h4>
        <hr class="text-white">

        {{-- <strong class="px-3 mb-1 text-muted">REPORTS</strong> --}}
        <a href="{{ route('admin.dashboard') }}" class="nav-link">📊 Dashboard</a>
        <a href="{{ route('admin.votes.index') }}" class="nav-link">🗳️ Votes</a>

        {{-- <strong class="px-3 mt-3 mb-1 text-muted">MANAGE</strong> --}}
        <a href="{{ route('admin.voters.index') }}" class="nav-link">👥 Voters</a>
        <a href="{{ route('admin.positions.index') }}" class="nav-link">🏛️ Positions</a>
        <a href="{{ route('admin.candidates.index') }}" class="nav-link">👤 Candidates</a>

       

        <div class="mt-auto p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content d-flex flex-column">
        <div class="topbar">
            <div>Welcome, {{ Auth::user()->name }}</div>
            {{-- <div><a href="#" class="text-white text-decoration-none">Home</a></div> --}}
        </div>

        <div class="p-4">
            @yield('content')
        </div>
    </div>

</body>
</html>
