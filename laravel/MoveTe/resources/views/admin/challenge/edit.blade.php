@extends('layout.admin')

@section('content')

	<div class="card shadow">
		<div class="card-header py-3">
			Editar Desafio
		</div>
		<div class="card-body">

			<form method="POST" action="{{route('admin.challenge.update',$challenge)}}" >
                @csrf
                @method('PUT')
				@include('admin.challenge.partials.add-edit')

				<div class="d-flex gap-2">
					<button type="submit" class="btn btn-success" name="ok">Guardar</button>
					<a href="{{route('admin.challenge.index')}}" class="btn btn-secondary">Cancelar</a>
				</div>
			</form>
		</div>
	</div>

@endsection
