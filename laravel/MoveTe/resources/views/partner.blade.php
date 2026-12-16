@extends('layout.master')

@section('title')
    Partners & Sponsors
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/partner.css') }}">
@endsection

@section('content')
    <h1 class="text-center my-3">Parceiros e Patrocinadores</h1>
        <h3 class="text-left">Exemplos de Patrocinadores:</h3>
            <p>
            <strong>Nome:</strong>
                @foreach ($sponsors as $sponsor)
                        {{ $sponsor->name }}@if(!$loop->last), @endif
                @endforeach
            </p>
    <h1 class="text-center my-3">Torne-se nosso Parceiro ou Patrocinador</h1>

    <div class="row justify-content-center g-3" style="margin-top: 20px; margin-bottom: 20px;">

        <div class="col-12 col-md-5 col-lg-3 me-lg-3" style="background-color: #0C3A16; border-radius: 20px; padding: 10px;">
            <h4 class="text-center" style="color: #FDC449;">Quer ser nosso Parceiro</h4>
            <form action="{{ route('partners.store') }}" method="POST">
                @csrf
                <div class="text-center mb-3" style="color: white;">
                    <label for="exampleInputEmail1" class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control w-50 mx-auto" id="exampleInputEmail1">
                    <label for="descricao" class="form-label">Descrição:</label>
                    <input type="text" name="description" class="form-control w-50 mx-auto" id="descricao">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary my-3" style="background-color: #FDC449; border-color: #FDC449; color: black; border-radius: 20px; width: 200px; font-weight: bold;">
                        Ser Parceiro
                    </button>
                </div>
            </form>
        </div>

        <div class="col-12 col-md-5 col-lg-3 me-lg-3" style="background-color: #0C3A16; border-radius: 20px; padding: 10px;">
            <h4 class="text-center" style="color: #FDC449;">Quer ser nosso Patrocinador</h4>
            <form action="{{ route('sponsor.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="text-center mb-3" style="color: white;">
                    <label for="nome" class="form-label">Nome:</label>
                    <input type="text" name="name" class="form-control w-50 mx-auto" id="nome">
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    <label for="exampleInputEmail2" class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control w-50 mx-auto" id="exampleInputEmail2">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    <label for="image" class="form-label">Imagem:</label>
                    <input type="file" name="image" class="form-control w-50 mx-auto" id="image">
                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary my-3" style="background-color: #FDC449; border-color: #FDC449; color: black; border-radius: 20px; width: 200px; font-weight: bold;">
                        Ser Patrocinador
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
