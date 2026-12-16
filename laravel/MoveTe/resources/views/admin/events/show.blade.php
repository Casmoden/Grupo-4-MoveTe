@extends('layout.admin')

@section('content')

     <div class="card shadow">
        <div class="card-header py-3">
			Informação do evento
        </div>
        <div class="card-body">

			<div><strong>Titulo:</strong> {{ $event->title }} </div>
			<div><strong>Data:</strong> {{ $event->date }} </div>
			<div><strong>Hora:</strong> {{ $event->time }} </div>
			<div><strong>Local:</strong> {{ $event->local }} </div>
            <div><strong>Distância:</strong> {{ $event->distance }} </div>
		</div>
	</div>

@endsection
