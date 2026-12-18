<?php
namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();
        return view('admin.events.index', compact('events'));
        /*
        return view('admin.events.index', ['events'=>$events,'xpto'=>$xpto]);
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
        $event = new Event();
        return view('admin.events.create', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventRequest $request)
    {
        //Event::create($fields);
        //Event::create(['name' => $fields['name']]);
        $fields   = $request->validated();
        $event = new Event();
        $event->fill($fields);
        $event->save();

        return redirect()->route('admin.events.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('admin.events.show', compact("event"));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EventRequest $request, Event $event)
    {
        $fields = $request->validated();

        /*$event->update($fields);
        $event->update(['name' => $fields['name']]);*/

        $event->fill($fields);
        $event->save();
        return redirect()->route('admin.events.index')
            ->with('success', 'Categoria atualizada com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        if ($event->participations()->exists()) {
            return redirect()->route('admin.events.index')
                ->withErrors(['delete' =>
                    'O evento que tentou eliminar tem participações associadas']);
        }
        $event->delete();
        return redirect()->route('admin.events.index')
            ->with('success', 'Evento eliminado com sucesso');
    }
}
