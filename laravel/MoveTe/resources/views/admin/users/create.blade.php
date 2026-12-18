@extends('layout.admin')

@section('content')
    <div class="card shadow">
        <div class="card-header py-3">
            Novo utilizador
        </div>
        <div class="card-body">

            <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.users.partials.add-edit')


                <div class="mb-3">
                    <label for="inputPassword" class="form-label">Palavra-passe</label>
                    <input type="password" class="form-control" name="password" id="inputPassword" required>
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="inputCPassword" class="form-label">Confirmar Palavra-passe</label>
                    <input type="password" class="form-control" name="password_confirmation" id="inputCPassword" required>
                    @error('password_confirmation')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success" name="ok">Guardar</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
