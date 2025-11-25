<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VoterController extends Controller
{
    public function index()
    {
        $voters = Voter::with('user')->paginate(10);
        return view('admin.voters.index', compact('voters'));
    }

    public function create()
    {
        return view('admin.voters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'student_id' => 'required|unique:voters,student_id',
            'class'      => 'required|string|max:255',
            'section'    => 'nullable|string|max:255',
            'password'   => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => 'user',
            'password' => Hash::make($request->password),
        ]);

        Voter::create([
            'user_id'    => $user->id,
            'student_id' => $request->student_id,
            'class'      => $request->class,
            'section'    => $request->section,
        ]);

        return redirect()->route('admin.voters.index')->with('success', 'Voter added successfully.');
    }

    public function show($id)
    {
        $voter = Voter::with('user')->findOrFail($id);
        return view('admin.voters.show', compact('voter'));
    }

    public function edit($id)
    {
        $voter = Voter::with('user')->findOrFail($id);
        return view('admin.voters.edit', compact('voter'));
    }

    public function update(Request $request, $id)
    {
        $voter = Voter::with('user')->findOrFail($id);

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $voter->user->id,
            'student_id' => 'required|unique:voters,student_id,' . $voter->id,
            'class'      => 'required|string|max:255',
            'section'    => 'nullable|string|max:255',
        ]);

        $voter->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $voter->update([
            'student_id' => $request->student_id,
            'class'      => $request->class,
            'section'    => $request->section,
        ]);

        return redirect()->route('admin.voters.index')->with('success', 'Voter updated successfully.');
    }

    public function destroy($id)
    {
        $voter = Voter::findOrFail($id);

        if ($voter->user) {
            $voter->user->delete();
        }

        $voter->delete();

        return redirect()->route('admin.voters.index')->with('success', 'Voter deleted successfully.');
    }
}
