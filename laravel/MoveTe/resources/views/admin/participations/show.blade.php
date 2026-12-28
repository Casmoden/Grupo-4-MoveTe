@extends('layout.admin')

@section('content')

     <div class="card shadow">
        <div class="card-header py-3">
			Informação do participante
        </div>
        <div class="card-body">

			<div><strong>Nome:</strong> {{ $participation->user?->name }} </div>
			<div><strong>Email:</strong> {{ $participation->user?->email }} </div>
			<div><strong>Data de Inscrição:</strong> {{ $participation->date }} </div>
			<div><strong>Evento:</strong> {{ $participation->event?->title }} </div>
            
		</div>
	</div>

@endsection
