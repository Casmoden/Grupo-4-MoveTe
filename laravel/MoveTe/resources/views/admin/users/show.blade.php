@extends('layout.admin')

@section('content')
    <div class="card shadow">
        <div class="card-header py-3">
            Informação do Utilizador
        </div>
        <div class="card-body">
            @if ($user->photo)
                <div>
                    <img alt="User photo" src="{{ $user->pathToPhoto }}" class="img-post">
                </div>
            @endif


            <div><strong>Nome:</strong> {{ $user->name }} </div>
            <div><strong>E-mail:</strong> {{ $user->email }} </div>
        </div>
    </div>
@endsection
