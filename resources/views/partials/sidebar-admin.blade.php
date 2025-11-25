 


{{-- resources/views/partials/sidebar-admin.blade.php --}}


  <style> 
      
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
       
    </style> 

<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-white mb-4">Voting<span class="text-info">System</span></h4>
    <hr class="text-white">

    <a href="{{ route('admin.dashboard') }}" class="nav-link">📊 Dashboard</a>
    <a href="{{ route('admin.votes.index') }}" class="nav-link">🗳️ Votes</a>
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



