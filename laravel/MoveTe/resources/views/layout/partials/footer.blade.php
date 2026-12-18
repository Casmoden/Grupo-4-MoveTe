<footer>
    <footer class="footer-adocao border-top">
        <div class="container">
            <div class="row py-5">
                <div class="col-12 col-lg-3 mb-4 mb-lg-0 text-center text-lg-start">
                    <a class="footer-brand" href="{{ route('index') }}">
                        <img src="{{ asset('img/LogotipoFooter.png') }}" alt="Logo MoveTe"
                            style="max-width: 300px; max-height: 100px;" />
                    </a>
                    <p class="mt-2" style="font-size: 0.8rem">A nossa missão é transformar hábitos e combater
                        o sedentarismo com foco no bem-estar, saúde e comunidade.</p>
                </div>

                <div class="col-12 col-lg-9">
                    <div class="row">
                        <div class="col-6 col-lg-2 mb-3">
                            <h5>Para Iniciantes</h5>
                            <ul class="nav flex-column">
                                <li><a class="dropdown-item" href="{{ route('regulationsSafety') }}">Regras</a></li>
                                <li><a class="dropdown-item" href="{{ route('healthAdvice') }}">Conselhos de Saúde</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('walkerCode') }}">Código de Caminhante</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-6 col-lg-3 mb-3">
                            <h5>Atividades</h5>
                            <ul class="nav flex-column">
                                <li><a class="dropdown-item" href="{{ route('challenge.index') }}">Desafios</a></li>
                                <li><a class="dropdown-item" href=" # ">Receitas</a></li>
                                <li><a class="dropdown-item" href="{{ route('events.index') }}">Eventos</a></li>
                                <li><a class="dropdown-item" href=" # ">Resultados</a></li>
                            </ul>
                        </div>
                        <div class="col-6 col-lg-3 mb-3">
                            <h5>A nossa Instituição</h5>
                            <ul class="nav flex-column">
                        <li><a class="dropdown-item" href="{{ route('contacts') }}">Contactos</a></li>
                        <li><a class="dropdown-item" href="{{ route('volunteer') }}">Área de Voluntário</a></li>
                        <li><a class="dropdown-item" href="{{ url('/partner') }}">Parceiros</a></li>
                        <li><a class="dropdown-item" href="{{ route('news') }}">Notícias</a></li>
                        <li><a class="dropdown-item" href="{{ route('aboutUs') }}">Sobre nós</a></li>
                            </ul>
                        </div>
                        <div class="col-6 col-lg-3 mb-3">
                            <h5>Links Rápidos</h5>
                            <ul class="nav flex-column">
                                <li><a class="dropdown-item" href="{{ route('accessibilityPolicy') }}">Politica de
                                        acessibilidade</a></li>
                                <li><a class="dropdown-item" href="#">Politica de privacidade</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('termsConditions') }}">Termos e Condições</a></li>
                                <li><a class="dropdown-item" href="{{ route('cookies') }}">Cookies</a></li>
                                <li><a class="dropdown-item" href="{{ route('faq') }}">FAQ</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between py-4 border-top">
                <p class="mb-0">© 2026 MoveTe. Todos os direitos reservados.</p>
                <ul class="list-unstyled d-flex social-icons mb-0">
                    <li class="ms-3">
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    </li>
                    <li class="ms-3">
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </footer>
</footer>
