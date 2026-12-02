@extends('layout.master')

@section('title')
    Eventos
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/events.css') }}">
@endsection

@section('content')
    <section class="container py-3">
        <form class="registrar-evento mx-auto p-3">
            <h2 class="registrar-evento mb-2">Inscreve-te num evento</h2>

            <div class="mb-3">
                <label for="event_id" class="registrar-evento mb-1">Evento</label>
                <select id="event_id" name="event_id" class="registrar-evento px-2 py-1">
                    <option value="" selected disabled>Seleciona um evento</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="registrar-evento d-block mx-auto px-3 py-1">
                Inscrever-te
            </button>
        </form>
    </section>
@endsection
