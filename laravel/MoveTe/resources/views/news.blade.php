@extends('layout.master')

@section('title')
    News - Giroto
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endsection

@section('content')
    <section class="news-page" aria-label="Notícias">
        <div class="news-intro">
            <img class="news-banner" src="{{ asset('img/news/banner_news.webp') }}" alt="banner de notícias" />
            <div class="container intro-inner">
                <div class="intro-panel">
                    <h1 class="news-title">Notícias MoveTe</h1>
                    <p class="news-subtitle">Todas as atualizações dos nossos eventos, novidades e qualquer coisa no meio num simples espaço!</p>
                </div>
            </div>
        </div>

        <div class="container news-content">
            @if ($featuredNews)
                <article class="news-feature" aria-label="Notícia mais recente">
                    <div class="feature-image">
                        <img
                            src="{{ $featuredNews->image ? $featuredNews->path_to_image : asset('img/news/default.jpg') }}"
                            alt="{{ $featuredNews->title }}"
                        >
                    </div>
                    <div class="feature-body">
                        <span class="feature-label">Notícia mais recente</span>
                        <h2>{{ $featuredNews->title }}</h2>
                        <p>{{ $featuredNews->description }}</p>
                        <time datetime="{{ $featuredNews->created_at->toDateString() }}">
                            {{ $featuredNews->created_at->format('d/m/Y') }}
                        </time>
                    </div>
                </article>
            @endif

            <section class="news-list" aria-label="Grelha de notícias">
                <div class="news-list-heading" aria-hidden="true">

                </div>
                <div class="news-grid">

                    @foreach ($news as $new)

                    <article class="news-card">
                        <div class="card-image">
                            <img
                                src="{{ $new->image ? $new->path_to_image : asset('img/news/default.jpg') }}"
                                alt="{{ $new->title }}"
                                loading="lazy"
                            >
                        </div>
                        <div class="card-body">
                            <h2>{{ $new->title }}</h2>
                            <p>{{ $new->description }}</p>
                        </div>
                    </article>
                     @endforeach

                </div>
                @if ($news->hasPages())
                    <nav class="news-pagination" aria-label="Paginação das notícias">
                        {{ $news->links('pagination::bootstrap-5') }}
                    </nav>
                @endif
            </section>
        </div>
    </section>
@endsection
