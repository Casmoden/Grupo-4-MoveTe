@extends('layout.master')

@section('title')
    Eventos
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/events.css') }}">
@endsection

@section('content')
    <h1>Eventos</h1>

    <form>
        <div class="mb-3">
            <h2>Inscreve-te num evento</h2>
            <label for="disabledSelect" class="form-label">Evento</label>
            <select id="disabledSelect" class="form-select">
                <option>Disabled select</option>
            </select>
        </div>
        <button type="submit">Inscrever-te</button>
    </form>
@endsection
