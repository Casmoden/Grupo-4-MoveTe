<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard - CTeSP Desenvolvimento Web e Multimédia</title>

    <!-- Custom styles for dataTables -->
    <link href="{{ asset('vendor/datatables/dataTables.min.css') }}" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/sb-admin.css') }}" rel="stylesheet">

</head>

<body id="page-top" class="sb-nav-fixed">

    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}"><img src="{{ asset('img/logo.png') }}"
                alt="" class="img-logo"></a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto me-3 me-lg-4">
            <li class="nav-item dropdown">
                @auth
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="me-2 d-none d-lg-inline text-gray-200 small">{{ Auth::user()->name }}</span>
                        <img class="img-profile rounded-circle" alt="Photo User" src="{{ Auth::user()->pathToPhoto }}">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="">Perfil</a></li>
                        <li><a class="dropdown-item" href="{{ route('password.change') }}">Alterar Palavra-Passe</a></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                data-bs-target="#logoutModal">Logout</a></li>
                    </ul>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                @endauth
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        @if (Auth::check())
                            <div class="sb-sidenav-menu-heading">Gestão</div>

                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                                    data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
                                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                    Utilizadores
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <div class="collapse" id="collapseUsers" aria-labelledby="headingOne"
                                    data-bs-parent="#sidenavAccordion">
                                    <nav class="sb-sidenav-menu-nested nav">
                                        <a class="nav-link" href="{{ route('admin.users.index') }}">Listagem</a>
                                        <a class="nav-link" href="{{ route('admin.users.create') }}">Adicionar
                                            Utilizadores</a>
                                    </nav>
                                </div>

 <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                                    data-bs-target="#collapseEvents" aria-expanded="false" aria-controls="collapseEvents">
                                    <div class="sb-nav-link-icon"><i class="fas fa-calendar-alt"></i></div>
                                    Eventos
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <div class="collapse" id="collapseEvents" aria-labelledby="headingOne"
                                    data-bs-parent="#sidenavAccordion">
                                    <nav class="sb-sidenav-menu-nested nav">
                                        <a class="nav-link" href="{{ route('admin.events.index') }}">Listagem</a>
                                        <a class="nav-link" href="{{ route('admin.events.create') }}">Adicionar
                                            Eventos</a>
                                    </nav>
                                </div>

                                 <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                                    data-bs-target="#collapseParticipations" aria-expanded="false" aria-controls="collapseParticipations">
                                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                    Participações
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <div class="collapse" id="collapseParticipations" aria-labelledby="headingOne"
                                    data-bs-parent="#sidenavAccordion">
                                    <nav class="sb-sidenav-menu-nested nav">
                                        <a class="nav-link" href="{{ route('admin.participations.index') }}">Listagem</a>
                                        <a class="nav-link" href="{{ route('admin.participations.create') }}">Adicionar
                                            Participações</a>
                                    </nav>
                                </div>

                        @endif
                    </div>
                </div>
                @auth
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        {{ Auth::user()->name }}
                    </div>
                @endauth
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid p-4">
                    @if ($errors->any())
                        @include ('layout.partials.error')
                    @endif
                    @if (!empty(session('success')))
                        @include ('layout.partials.success')
                    @endif

                    <!-- Begin Page Content -->
                    @yield('content')
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-center small">
                        <div class="text-muted">Copyright &copy; CTeSP Desenvolvimento Web e Multimédia</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded-circle" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Janela Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Confirmar Saída</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    Tem a certeza de que pretende terminar a sessão?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" form="logoutForm" class="btn btn-primary" id="confirmLogoutBtn">Terminar Sessão</button>
                </div>
            </div>
        </div>
    </div>
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
    <!-- Font Awesome JavaScript-->
    <script src="{{ asset('vendor/fontawesome/all.js') }}"></script>
    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/sb-admin/scripts.js') }}"></script>
    <!-- DataTables JavaScript-->
    <script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>

    @yield('scripts')

</body>

</html>
