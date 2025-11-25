 @extends('layouts.admin')

@section('title', 'Voting Results')

@section('content')
<div class="container mt-4">
    <h2>Voting Results</h2>

    @foreach($positions as $position)
        <div class="card mb-4">
            <div class="card-header">
                <h5>{{ $position->name }}</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Total Votes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($results[$position->id] as $result)
                            <tr>
                                <td>{{ $result->candidate->user->name ?? 'N/A' }}</td>
                                <td>{{ $result->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2">No votes yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
@endsection 




