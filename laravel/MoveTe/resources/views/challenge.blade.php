@extends('layout.master')

@section('title')
    Desafios Iniciais
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/challenge.css') }}">
@endsection

@section('content')
    <section class="hero-section">
        <img src="{{ asset('img/challenge/banner.png') }}" class="banner position-absolute" alt="banner">
        <div class="text-banner position-relative">
            <h2 class="hero-title mb-3">
                Bem-vindo ao teu novo caminho para o bem-estar!
            </h2>
            <p class="hero-subtitle mb-0">
                Dicas e apoio para quem está a começar a caminhar ou correr, ao teu ritmo.
            </p>
        </div>
    </section>

    <section class="container">
        <h3>DESAFIO DA SEMANA</h3>
        <div>
            <strong>Nome do Desafio:</strong> O Primeiro Passo (15 Minutos de Liberdade)
        </div>
        <div>
            <strong>Categoria:</strong> Caminhada
        </div>
        <div>
            <strong>Dificuldade:</strong> Muito Fácil
        </div>
        <div>
            <strong>Duração:</strong> 7 Dias
        </div>
        <div>
            <strong>Descrição:</strong> O objetivo desta semana não é correr nem ficar sem folgo.
            É apenas vestir uma roupa confortável e caminhar durante 15 minutos seguidos, 3 vezes por semana.
        </div>
        <div>
            <strong>O que fazer:</strong>
            <ul>
                <li>Segunda-feira: 15 min de caminhada suave no teu bairro.</li>
                <li>Quarta-feira: 15 min de caminhada num parque ou zona verde.</li>
                <li>Sábado: 20 min de caminhada com um amigo ou ouvir um podcast.</li>
            </ul>
        </div>
    </section>
    <section>
        <div class="backcolor px-5">
            <h3 class="pt-3 px-4 text-center">Quem participou</h3>
            <div class="container pb-3">
                <div class="row align-items-center row-gap-5">
                    <div class="col-12 col-lg-6">
                        <div class="participante">
                            <img src="{{ asset('img/challenge/Marta.png') }}" class="people" alt="Marta" />
                            <div class="participante_texto">
                                <p class="opinion">
                                    "Achava que nunca ia conseguir correr 30 segundos seguidos sem morrer de falta de ar,
                                    mas com calma consegui! Recomendo a todos."
                                </p>
                                <p class="Nome">Marta Silva</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="participante">
                            <img src="{{ asset('img/challenge/Paulo.png') }}" class="people" alt="Paulo" />
                            <div class="participante_texto">
                                <p class="opinion">
                                    "Sempre achei que a corrida não era. Experimentei o desafio de 15 minutos e ir ao meu
                                    próprio ritmo fez toda a diferença. Hoje sinto-me melhor!"
                                </p>
                                <p class="Nome">Paulo Santos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="participante">
                            <img src="{{ asset('img/challenge/Joana.png') }}" class="people" alt="Joana" />
                            <div class="participante_texto">
                                <p class="opinion">
                                    "O desafio de sair de casa logo de manhã mudou completamente a minha rotina. Saber que
                                    havia mais pessoas a fazer o mesmo deu-me o empurrão que precisava."
                                </p>
                                <p class="Nome">Joana Martins</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="participante">
                            <img src="{{ asset('img/challenge/Mario.png') }}" class="people" alt="mario" />
                            <div class="participante_texto">
                                <p class="opinion">
                                    "Tinha muita vergonha de sair à rua para caminhar, pois achava que todos me iam julgar
                                    por estar fora de forma. Este desafio ensinou-me a focar no meu próprio ritmo e a
                                    celebrar cada pequeno avanço
                                </p>
                                <p class="Nome">Mário Santos</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="my-3">
        <div class="container">
            <h3 class="text-center mb-4">Se tiver interesse, temos outros Desafios</h3>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-2 g-4">
                @foreach ($challenge as $challenges)
                    <div class="col">
                        <div @class([
                            'card h-100',
                            'bg-success text-white' => $challenges->difficulty === 'Fácil',
                            'bg-warning text-dark' => $challenges->difficulty === 'Médio',
                            'bg-danger text-white' => $challenges->difficulty === 'Difícil',
                        ])>
                            <div class="card-body">
                                <h4 class="card-title">{{ $challenges->name }}</h4>
                                <p class="card-text mb-0"><strong>Dificuldade:</strong> {{ $challenges->difficulty }}</p>
                                <p class="card-text mb-0"><strong>Duração:</strong> {{ $challenges->duration }} dias</p>
                                <p class="card-text mb-0"><strong>Descrição:</strong> {{ $challenges->description }}</p>
                                <p class="card-text mb-0"><strong>O que fazer:</strong> {{ $challenges->todo }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
