 @extends('layouts.admin-dashboard')

@section('title', 'Admin Dashboard')

@section('content')
    <h2 class="mb-4">Welcome to the Dashboard</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Voters</h5>
                    <h3>{{ $totalVoters ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Candidates</h5>
                    <h3>{{ $totalCandidates ?? 0 }}</h3>
                </div>
            </div>
        </div>
         <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Votes</h5>
                    <h3>{{ $totalVotes ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
@endsection 



