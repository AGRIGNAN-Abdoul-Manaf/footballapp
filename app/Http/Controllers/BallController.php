<?php

namespace App\Http\Controllers;

use App\Models\Ball;
use Illuminate\Http\Request;


class BallController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $balls = Ball::all();
        return view('balls.index', compact('balls'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('balls.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:balls|max:255',
            'second_name' => 'required|unique:balls|max:255',
        ]);

        Ball::create([
            'date' => $request->date,
            'time' => $request->time,
            'name' => $request->name,
            'second_name' => $request->second_name,
            
            
        ]);
        return redirect()->route('balls.index')->with('success', "Match ajouté avec succès.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ball = Ball::find($id);
        return view('balls.show', [
            'ball' => $ball,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ball = Ball::find($id);
        return view('balls.edit', [
            'ball' => $ball,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'second_name' => 'required|max:255',
        ]);

        Ball::find($id)->update([
            'date' => $request->date,
            'time' => $request->time,
            'name' => $request->name,
            'second_name' => $request->second_name,
        ]);
        return back()->with('success', "Match ajouté avec succès.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Ball::find($id)->delete();
        return redirect()->route('balls.index')->with('success', "Match supprimé avec succès.");
    }
}
