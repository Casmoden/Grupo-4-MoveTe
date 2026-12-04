<?php

namespace App\Http\Controllers;

use App\Models\Participation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => [
                'required',
                'integer',
                Rule::exists('events', 'id')
                    ->whereNull('deleted_at')
                    ->where(fn ($query) => $query->whereDate('date', '>=', now()->toDateString())),
            ],
        ]);

        Participation::create([
            'user_id' => $request->user()->id,
            'event_id' => $validated['event_id'],
            'date' => now()->toDateString(),
        ]);

        return redirect()
            ->route('events.index')
            ->with('status', 'Inscrição realizada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Participation $participation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Participation $participation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Participation $participation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Participation $participation)
    {
        //
    }
}
