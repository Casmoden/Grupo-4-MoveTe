@extends('layout.admin')

@section('content')
    <div class="card shadow">
        <div class="card-header py-3">
            Editar utilizador
        </div>
        <div class="card-body">

            <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="d-flex flex-row gap-3">
                    <div class="flex-grow-1">
                        @include('admin.users.partials.add-edit')
                    </div>
                    @if ($user->photo)
                        <div class="mb-3 d-flex flex-column align-items-middle">
                            <img alt="User photo" src="{{ $user->pathToPhoto }}" width="200" class="mb-3">
                            <button type="submit" class="btn btn-danger" form="user-photo-form">
                                Eliminar foto</button>
                        </div>
                    @endif
                </div>


                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success" name="ok">Guardar</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
            @if ($user->photo)
                <form action="{{ route('admin.users.destroyPhoto', $user) }}" method="POST" id="user-photo-form"
                    class="d-inline" onsubmit="return confirm('Tem a certeza que quer eliminar a foto do utilizador?')">
                    @csrf
                    @method('DELETE')
                </form>
            @endif

            <a href="{{ route('admin.users.sendActivationEmail', $user) }}" class="btn btn-primary  mt-3">Enviar email de ativação</a>
        </div>
    </div>
@endsection
