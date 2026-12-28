<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParticipationRequest;
use App\Models\Event;
use App\Models\Participation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipationController extends Controller
{
    public function storeForAuthenticatedUser(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', Rule::exists('events', 'id')],
        ]);

        $userId = $request->user()->id;
        $alreadyEnrolled = Participation::where('user_id', $userId)
            ->where('event_id', $validated['event_id'])
            ->exists();

        if ($alreadyEnrolled) {
            return back()->withErrors([
                'event_id' => 'Já estás inscrito neste evento.',
            ]);
        }

        Participation::create([
            'user_id' => $userId,
            'event_id' => $validated['event_id'],
            'date' => now()->toDateString(),
        ]);

        return redirect()->route('events.index')
            ->with('status', 'Inscrição realizada com sucesso.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $participations = Participation::with(['user', 'event'])->get();
        return view('admin.participations.index', compact('participations'));
        /*
        return view('admin.participations.index', ['participations'=>$participations,'xpto'=>$xpto]);
        return view('admin.events.index')->withEvents($events)->withXpto($xpto);
        return view('admin.events.index')->with('events', $events)
                                             ->with('xpto', $xpto);
        */

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $participation = new Participation();
        $users = User::orderBy('email')->get();
        $events = Event::orderBy('title')->get();
        return view('admin.participations.create', compact('participation', 'users', 'events'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ParticipationRequest $request)
    {
        $fields = $request->validated();
        $fields['date'] = now()->toDateString();
        $participation = new Participation();
        $participation->fill($fields);
        $participation->save();

        return redirect()->route('admin.participations.index')
            ->with('success', 'Participação criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Participation $participation)
    {
        $participation->load(['user', 'event']);
        return view('admin.participations.show', compact("participation"));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Participation $participation)
    {
        $users = User::orderBy('email')->get();
        $events = Event::orderBy('title')->get();
        return view('admin.participations.edit', compact('participation', 'users', 'events'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ParticipationRequest $request, Participation $participation)
    {
        $fields = $request->validated();

        /*$event->update($fields);
        $event->update(['name' => $fields['name']]);*/

        $participation->fill($fields);
        $participation->save();
        return redirect()->route('admin.participations.index')
            ->with('success', 'Participação atualizada com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Participation $participation)
    {
        $participation->delete();
        return redirect()->route('admin.participations.index')
            ->with('success', 'Participação eliminada com sucesso');
    }
}
