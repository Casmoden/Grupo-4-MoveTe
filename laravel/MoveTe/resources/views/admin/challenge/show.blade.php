@extends('layout.admin')

@section('content')

     <div class="card shadow">
        <div class="card-header py-3">
			Informação do Desafio
        </div>
        <div class="card-body">

			<div><strong>Nome:</strong> {{ $challenge->name }} </div>
			<div><strong>O que fazer:</strong> {{ $challenge->todo }} </div>
			<div><strong>Categoria:</strong> {{ $challenge->category }} </div>
			<div><strong>Dificuldade:</strong> {{ $challenge->difficulty }} </div>
            <div><strong>Descrição:</strong> {{ $challenge->description }} </div>
            <div><strong>Duração:</strong> {{ $challenge->duration }} </div>
		</div>
	</div>

@endsection
