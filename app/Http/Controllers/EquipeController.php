<?php

namespace App\Http\Controllers;
use App\Models\Ball;
use App\Models\Equipe;
use Illuminate\Http\Request;


class EquipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $balls = Ball::all(); // <-- RÉCUPÈRE LES MATCHS
        return view('balls.index', [
            'balls' => $balls, // <-- PASSE LA VARIABLE CORRECTE À LA VUE
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('equipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:equipes|max:255',
        ]);

        Equipe::create([
            'name' => $request->name,
            'year' => $request->year,
            'number' => $request->number,
            
            
        ]);
        return redirect()->route('equipes.index')->with('success', "Equipe ajoutée avec succès.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $equipe = Equipe::find($id);
        return view('equipes.show', [
            'equipe' => $equipe,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $equipe = Equipe::find($id);
        return view('equipes.edit', [
            'equipe' => $equipe,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        Equipe::find($id)->update([
            'name' => $request->name,
            'year' => $request->year,
            'number' => $request->number,
        ]);
        return back()->with('success', "Equipe ajoutée avec succès.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Equipe::find($id)->delete();
        return redirect()->route('equipes.index')->with('success', "Equipe supprimée avec succès.");
    }
}
