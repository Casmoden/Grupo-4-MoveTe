@extends('layout.admin')

@section('content')

	<div class="card shadow">
		<div class="card-header py-3">
			Editar participante
		</div>
		<div class="card-body">

			<form method="POST" action="{{route('admin.participations.update',$participation)}}" >
                @csrf
                @method('PUT')
				@include('admin.participations.partials.add-edit')

				<div class="d-flex gap-2">
					<button type="submit" class="btn btn-success" name="ok">Guardar</button>
					<a href="{{route('admin.participations.index')}}" class="btn btn-secondary">Cancelar</a>
				</div>
			</form>
		</div>
	</div>

@endsection
