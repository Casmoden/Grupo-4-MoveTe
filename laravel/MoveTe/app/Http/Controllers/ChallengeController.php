<?php
namespace App\Http\Controllers;

use App\Http\Requests\ChallengeRequest;
use App\Models\Challenge;

class ChallengeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $challenges = Challenge::all();
        return view('admin.challenge.index', compact('challenges'));
        /*
        return view('admin.challenge.index', ['challenges'=>$challenges,'xpto'=>$xpto]);
        return view('admin.challenge.index')->withChallenges($challenges)->withXpto($xpto);
        return view('admin.challenge.index')->with('challenges', $challenges)
                                             ->with('xpto', $xpto);
        */

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $challenge = new Challenge();
        return view('admin.challenge.create', compact('challenge'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChallengeRequest $request)
    {
        //Challenge::create($fields);
        //Challenge::create(['name' => $fields['name']]);
        $fields   = $request->validated();
        $challenge = new Challenge();
        $challenge->fill($fields);
        $challenge->save();

        return redirect()->route('admin.challenge.index')
            ->with('success', 'Desafio criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Challenge $challenge)
    {
        return view('admin.challenge.show', compact("challenge"));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Challenge $challenge)
    {
        return view('admin.challenge.edit', compact('challenge'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChallengeRequest $request, Challenge $challenge)
    {
        $fields = $request->validated();

        /*$challenge->update($fields);
        $challenge->update(['name' => $fields['name']]);*/

        $challenge->fill($fields);
        $challenge->save();
        return redirect()->route('admin.challenge.index')
            ->with('success', 'Desafio atualizado com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Challenge $challenge)
    {
        $challenge->delete();
        return redirect()->route('admin.challenge.index')
            ->with('success', 'Desafio eliminado com sucesso');
    }
}
