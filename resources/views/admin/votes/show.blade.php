@extends('layouts.admin')

@section('title', 'Voter Votes')

@section('content')
<div class="container mt-4">
    <h2>Votes by Voter</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Position</th>
                <th>Candidate</th>
            </tr>
        </thead>
        <tbody>
            @foreach($votes as $vote)
                <tr>
                    <td>{{ $vote->position->name ?? 'N/A' }}</td>
                    <td>{{ $vote->candidate->user->name ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
