@extends('layout.master')

    @section('title')
    Código Caminhante - Giroto
    @endsection

   @section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/trail.css') }}">
@endsection

@section('content')
    <section class="intro" aria-labelledby="page-title">
        <h1 id="page-title">Deixa Apenas Pegadas: O Nosso Compromisso com a Natureza e os Trilhos</h1>
        <p class="lead">Correr na montanha e na floresta é um privilégio, não um direito adquirido.</p>
        <p>Cada trilho que percorremos é a casa de milhares de seres vivos e o resultado de séculos de história natural.
            Proteger este santuário é a missão de quem o corre.</p>
    </section>

    <section class="trail-content" aria-label="Recomendações para os trilhos">
        <div class="trail-image">
            <img src="{{ asset('img/trail/banner.jpg') }}" alt="Trilho">
        </div>
        <div class="guidelines">
            <p><strong>Zero Lixo.</strong> Guarda todas as embalagens, gel e resíduos na mochila até chegares a um caixote
                do lixo.</p>
            <p><strong>Siga o Caminho Principal.</strong> Nunca faças atalhos. Permanecer no trilho evita a erosão e protege
                a vegetação nativa.</p>
            <p><strong>Respeito Animal.</strong> Não perturbes a fauna selvagem nem o gado, e deixa todas as cancelas
                exatamente como as encontraste.</p>
            <p><strong>Empatia e Partilha.</strong> Os trilhos são de todos. Dá prioridade a quem sobe e abranda ao
                cruzar-te com outros utilizadores.</p>
            <p><strong>Plogging.</strong> Aproveita para apanhar qualquer lixo que encontres pelo caminho e deixa a natureza
                melhor do que a encontraste.</p>
        </div>
    </section>
    </main>
    </body>

    </html>
@endsection

