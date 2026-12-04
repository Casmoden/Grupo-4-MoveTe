@extends('layout.master')

@section('title')
    Eventos
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/events.css') }}">
@endsection

@section('content')
    <section class="container py-3">
        <h1 class="text-center mb-3">Eventos</h1>
        @guest
            <p class="text-center">Para te inscreveres num evento, inicia sessão ou cria uma conta.</p>
            <form action="{{ route('login') }}" method="GET">
                <button type="submit" class="login d-block mx-auto px-3 py-1">Fazer login</button>
            </form>
            <form action="{{ route('register') }}" method="GET">
                <button type="submit" class="registrar d-block mx-auto px-3 py-1">Registar</button>
            </form>
        @else
            <form action="{{ route('participations.store') }}" method="POST" class="registrar-evento mx-auto p-3">
                @csrf
                <h2 class="text-center mb-2">Inscreve-te num evento</h2>

                <div class="mb-3">
                    <label for="event_id" class="registrar-evento mb-1">Evento</label>
                    <select id="event_id" name="event_id" class="registrar-evento px-2 py-1">
                        <option value="" disabled @selected(old('event_id') === null)>Seleciona um evento</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" @selected(old('event_id') == $event->id)>{{ $event->title }}</option>
                        @endforeach
                    </select>
                    @error('event_id')
                        <p role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="registrar-evento d-block mx-auto px-3 py-1">
                    Inscrever-te
                </button>

                @if (session('status'))
                    <p role="status">{{ session('status') }}</p>
                @endif
            </form>
        @endguest
    </section>

    <section class="eventos-disponiveis mt-4">
        <h1 class="text-center mb-3">Próximos Eventos</h1>

        @if ($events->isEmpty())
            <p class="text-center">Não existem eventos futuros disponíveis.</p>
        @else
            <div class="eventos">
                @foreach ($events as $event)
                    <div class="evento-caixa">
                        <h2 class="text-center">{{ $event->title }}</h2>
                        <p><strong>Distância:</strong> {{ $event->distance }} km</p>
                        <p><strong>Local:</strong> {{ $event->local }}</p>
                        <p><strong>Data:</strong> {{ \Illuminate\Support\Carbon::parse($event->date)->format('d/m/Y') }}</p>
                        <p><strong>Hora:</strong> {{ \Illuminate\Support\Carbon::parse($event->hour)->format('H:i') }}</p>
                        <p><strong>Descrição:</strong> {{ $event->description }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

@endsection
