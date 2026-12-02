@extends('layout.master')

@section('title')
    Voluntariado
@endsection

@section('bodyClass')
    volunteer-page
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/volunteer.css') }}">
@endsection

@section('content')
    <section class="volunteer-hero">
        <div class="container">
            <h1>Torna-te <span>Voluntário</span></h1>
            <p>A MoveTe precisa de voluntários para ajudar a receber os participantes e organizar as caminhadas.</p>
        </div>
    </section>

    <section class="volunteer-content">
        <div class="container">
            <h2>Como podes ajudar</h2>

            <div class="help-grid">
                <article class="help-card">
                    <h3>1. Preparar o percurso</h3>
                    <p>Apoiar a montagem da sinalização com fitas e colocar os pontos de água antes da caminhada.</p>
                </article>
                <article class="help-card">
                    <h3>2. Receber quem chega</h3>
                    <p>DAR as boas-vindas e acolher novos praticantes.</p>
                </article>
                <article class="help-card">
                    <h3>3. Apoiar o grupo</h3>
                    <p>Acompanhar quem caminha a ritmo mais lento para garantir que ninguém fica para trás.</p>
                </article>
            </div>

            @if (session('success'))
                <div class="alert alert-success volunteer-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <form class="volunteer-form" action="{{ route('volunteer.store') }}" method="POST">
                @csrf

                <h2>Inscrição de Voluntário</h2>

                <div class="form-field">
                    <label for="name">Nome Completo</label>
                    <input id="name" name="name" type="text" value="{{ old('name', 'Gonçalo Estrelado') }}" required>
                    @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', 'goncalo@movete.pt') }}" required>
                    @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-field">
                    <label for="phone">Contacto Telefónico</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', '914 758 916') }}" required>
                    @error('phone')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-field">
                    <label for="role_preference">Como gostarias de ajudar?</label>
                    <select id="role_preference" name="role_preference" required>
                        <option value="Receber e acolher participantes" {{ old('role_preference') === 'Receber e acolher participantes' ? 'selected' : '' }}>Receber e acolher participantes</option>
                        <option value="Preparar o percurso" {{ old('role_preference') === 'Preparar o percurso' ? 'selected' : '' }}>Preparar o percurso</option>
                        <option value="Apoiar o grupo" {{ old('role_preference') === 'Apoiar o grupo' ? 'selected' : '' }}>Apoiar o grupo</option>
                    </select>
                    @error('role_preference')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="form-field">
                    <label for="availability">Disponibilidade</label>
                    <textarea id="availability" name="availability" rows="4" required>{{ old('availability', 'Posso ajudar aos sábados de manhã e terças ao fim da tarde.') }}</textarea>
                    @error('availability')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <button type="submit">Enviar Inscrição de Voluntário</button>
            </form>
        </div>
    </section>
@endsection
