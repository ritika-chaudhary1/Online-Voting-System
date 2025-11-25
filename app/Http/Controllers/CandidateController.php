<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\User;
use App\Models\Position;

use Illuminate\Http\Request;

class CandidateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $candidates = Candidate::with(['user','position'])->paginate(10);
        return view('admin.candidates.index' , compact('candidates'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::where('role', 'user')->get();
        $positions = Position::all();
        return view('admin.candidates.create' , compact('users', 'positions'));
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
        'user_id' => 'required|exists:users,id',
        'position_id' => 'required|exists:positions,id',
        'symbol' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        'manifesto' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif', 
    ]);


    // Initialize candidate data
    $data = $request->only('user_id', 'position_id',  'manifesto');


    //for symbol

    if ($request->hasFile('symbol')) {
    $file = $request->file('symbol');
    $filename = time() . '_symbol_' . $file->getClientOriginalName();
    $path = $file->storeAs('uploads/symbols', $filename, 'public');
    $data['symbol'] = $path;
}


    // Handle photo upload if present
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('uploads/candidates', $filename, 'public');

        $data['photo'] = $path; // add photo path to data
        
    }
    

    // Create candidate
    Candidate::create($data);

    return redirect()->route('admin.candidates.index')->with('success', 'Candidate added.');
}

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Candidate  $candidate
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $candidate = Candidate::with('user', 'position')->findOrFail($id);
        return view('admin.candidates.show', compact('candidate'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Candidate  $candidate
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $candidate = Candidate::findOrFail($id);
        $users = User::where('role', 'user')->get();
        $positions = Position::all();
        return view('admin.candidates.edit', compact('candidate', 'users', 'positions',));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Candidate  $candidate
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        $candidate = Candidate::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'position_id' => 'required|exists:positions,id',
            
            'symbol' => 'nullable|image|mimes:jpeg,png,jpg,gif',

            'manifesto' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif', // validate image

        ]);

        // $candidate->update($request->only('user_id', 'position_id', 'symbol','manifesto'));

            $candidate->fill($request->only('user_id', 'position_id',  'manifesto'));

            //for symbol
            if ($request->hasFile('symbol')) {
            $file = $request->file('symbol');
            $filename = time() . '_symbol_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/symbols', $filename, 'public');
            $candidate->symbol = $path;
}


        //for photo
        if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('uploads/candidates', $filename, 'public');

        // Optional: delete old photo from storage here if needed

        $candidate->photo = $path;
        
        
        }

       $candidate->save();
        return redirect()->route('admin.candidates.index')->with('success', 'Candidate updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Candidate  $candidate
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->delete();

        return redirect()->route('admin.candidates.index')->with('success', 'Candidate removed.');
    
    }
}
