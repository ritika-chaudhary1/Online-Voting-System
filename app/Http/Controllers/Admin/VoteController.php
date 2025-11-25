<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vote;
use App\Models\Voter;
use App\Models\Position;
use App\Models\Candidate;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $votes = Vote::with(['voter.user', 'candidate.user', 'candidate.position'])
                     ->latest()
                     ->paginate(10);

        return view('admin.votes.index', compact('votes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

   public function result()
    {
        $results = Vote::with('candidate.position')
                        ->get()
                        ->groupBy('candidate_id');

        // Get vote count per candidate
        $finalResults = [];

        foreach ($results as $candidate_id => $votes) {
            $candidate = $votes->first()->candidate;
            $finalResults[] = [
                'candidate' => $candidate,
                'position' => $candidate->position->name ?? '-',
                'total_votes' => $votes->count(),
            ];
        }

        return view('admin.votes.result', compact('finalResults'));
    }

   

    
   
}
