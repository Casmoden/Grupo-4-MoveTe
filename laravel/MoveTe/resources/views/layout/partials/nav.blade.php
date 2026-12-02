        <nav class="navbar navbar-expand-lg navbar-color">
            <div class="container-fluid">
                <a class="navbar-brand ps-3" href="{{ route('index') }}"><img src="{{ asset('img/Logo.png') }}"
                        alt="Logo MoveTe" style="max-width: 120px; max-height: 50px; transform: translateX(-13px)" /></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                        <li class="nav-item"><a class="nav-link text-dark" href="{{ route('index') }}">Início</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="#">Caminhadas</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="#">Resultados</a></li>
                        <li class="nav-item"><a class="nav-link text-dark {{ request()->routeIs('volunteer') ? 'active' : '' }}" href="{{ route('volunteer') }}">Voluntariado</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="{{ route('contacts') }}">Contactos</a></li>
                    </ul>
                </div>
            </div>
        </nav>
