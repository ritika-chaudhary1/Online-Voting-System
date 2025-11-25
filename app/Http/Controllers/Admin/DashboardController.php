<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use App\Models\Position;

use App\Models\Candidate;
use App\Models\Vote;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // $totalVoters = Voter::count();
        // $voted = Voter::where('is_voted', true)->count();
        // $totalCandidates = Candidate::count();
        // $totalVotes = Vote::count();

        // $recentVotes = Vote::with(['voter.user', 'candidate', 'position'])
        //                     ->latest()
        //                     ->take(5)
        //                     ->get();

        // return view('admin.dashboard', [
        //     'voterCount' => $totalVoters,
        //     'voted' => $voted,
        //     'candidateCount' => $totalCandidates,
        //     'positionCount' => $totalPositions,
        //     'voteCount' => $totalVotes,
        //     'recentVotes' => $recentVotes,

        // return view('admin.dashboard');

    
    
    $totalVoters = Voter::count(); 
    $totalCandidates = Candidate::count(); 
    $totalVotes = Vote::count();
    return view('admin.dashboard', compact('totalVoters', 'totalCandidates' , 'totalVotes'));

        // ]);
    
    }
}
