<?php

namespace App\Http\Controllers;
// namespace App\Http\Controllers\Admin;
// use App\Http\Controllers\Controller; 
use App\Http\Controllers\Controller;

use App\Models\Vote;
use App\Models\Position;
use App\Models\Voter;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class VoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $userId = Auth::id();
        $voter = Voter::where('user_id', $userId)->first();
        // dd($voter);

        if (!$voter || $voter->is_voted) {
            return redirect()->route('users.result')->with('info', 'You have already voted or are not a voter.');
        }

        $positions = Position::with('candidates.user')->get();
        return view('users.vote', compact('positions', 'voter'));

 }

    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      
//    $positions = Position::with('candidates.user')->get();
//         $voters = Voter::with('user')->get();
//         return view('admin.votes.create', compact('positions', 'voters'));

      $positions = Position::with('candidates.user')->get();
        $voters = Voter::with('user')->get();
        return view('admin.votes.create', compact('positions', 'voters'));
    


    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    

    public function store(Request $request)
{
$request->validate([
            'voter_id' => 'required|exists:voters,id',
            'position_votes' => 'required|array',
            'position_votes.*' => 'required|exists:candidates,id',
        ]);

        foreach ($request->position_votes as $position_id => $candidate_id) {
            Vote::create([
                'voter_id' => $request->voter_id,
                'candidate_id' => $candidate_id,
                'position_id' => $position_id,
            ]);
        }

        Voter::where('id', $request->voter_id)->update(['is_voted' => true]);

        return redirect()->route('users.result')->with('success', 'Your vote has been recorded.');
    


    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vote  $vote
     * @return \Illuminate\Http\Response
     */
    public function show($voter_id)
{
   
    // $votes = Vote::where('voter_id', $id)->with(['position', 'candidate.user'])->get();
    //     return view('admin.votes.show', compact('votes'));

    $votes = Vote::where('voter_id', $voter_id)->with(['position', 'candidate.user'])->get();
        return view('admin.votes.show', compact('votes'));
    
}




    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vote  $vote
     * @return \Illuminate\Http\Response
     */
    public function edit(Vote $vote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vote  $vote
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Vote $vote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vote  $vote
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vote $vote)
    {
        //
    }



    public function userResult()
{
    $results = Position::with(['candidates' => function ($query) {
        $query->withCount('votes')->with('user');
    }])->get();

    return view('users.result', compact('results'));
}



    public function result()
{
    $positions = Position::with(['candidates.user'])->get();

    $results = [];
    foreach ($positions as $position) {
        $votes = \App\Models\Vote::where('position_id', $position->id)
            ->selectRaw('candidate_id, COUNT(*) as total')
            ->groupBy('candidate_id')
            ->orderByDesc('total')
            ->get();

        $results[$position->id] = $votes;
    }

    return view('admin.votes.result', compact('positions', 'results'));
}

}
