<!doctype html>
<html lang="es" class="semi-dark">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    {{-- <link rel="icon" href="{{ asset('sonner/resources/template/assets/images/favicon-32x32.png') }}" --}}
    {{-- <link href="{{ asset('sonner/resources/template/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" --}}
    {{-- <link href="{{ asset('sonner/resources/template/assets/plugins/metismenu/css/metisMenu.min.css') }}" --}}
    {{-- <link href="{{ asset('sonner/resources/template/assets/css/pace.min.css') }}" rel="stylesheet" /> --}}
    {{-- <script src="{{ asset('sonner/resources/template/assets/js/pace.min.js') }}"></script> --}}
    {{-- <link href="{{ asset('sonner/resources/template/assets/css/bootstrap.min.css') }}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('sonner/resources/template/assets/css/bootstrap-extended.css') }}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('sonner/resources/template/assets/css/app.css') }}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('sonner/resources/template/assets/css/icons.css') }}" rel="stylesheet"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('sonner/resources/template/assets/css/dark-theme.css') }}" /> --}}
    {{-- <link rel="stylesheet" href="{{ asset('sonner/resources/template/assets/css/semi-dark.css') }}" /> --}}
    {{-- <link rel="stylesheet" href="{{ asset('sonner/resources/template/assets/css/header-colors.css') }}" /> --}}
    <link rel="icon" href="{{ asset('images/favicon-32x32.png') }}" type="image/png" />
    <!--plugins-->
    <link rel="stylesheet" href="plugins/notifications/css/lobibox.min.css" />
    <link href="{{ asset('plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />
    <!-- loader-->
    <link href="{{ asset('css/pace.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('js/pace.min.js') }}"></script>
    <!-- Bootstrap CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/icons.css') }}" rel="stylesheet">
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="{{ asset('css/dark-theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/semi-dark.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/header-colors.css') }}" />
    <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.4.120/build/pdf.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.4.120/web/pdf_viewer.min.css" rel="stylesheet">
    <title>NAABOL | PEAJE</title>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        <div class="sidebar-wrapper" data-simplebar="true">
            <div class="sidebar-header">
                <div>
                    <img src="{{ asset('images/naabol.png') }}" class="logo-icon" alt="logo icon">
                </div>
                <div>
                    <h4 class="logo-text">PEAJE</h4>
                </div>
                <div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
                </div>
            </div>
            <!--navigation-->
            <ul class="metismenu" id="menu">
                <li hidden>
                    <a href="javascript:;" class="has-arrow">
                        <div class="parent-icon"><i class='bx bx-home-circle'></i>
                        </div>
                        <div class="menu-title">Dashboard</div>
                    </a>
                    <ul>
                        <li> <a href="index.html"><i class="bx bx-right-arrow-alt"></i>Default</a>
                        </li>
                        <li> <a href="dashboard-eCommerce.html"><i class="bx bx-right-arrow-alt"></i>eCommerce</a>
                        </li>
                        <li> <a href="dashboard-analytics.html"><i class="bx bx-right-arrow-alt"></i>Analytics</a>
                        </li>
                        <li> <a href="dashboard-digital-marketing.html"><i class="bx bx-right-arrow-alt"></i>Digital
                                Marketing</a>
                        </li>
                        <li> <a href="dashboard-human-resources.html"><i class="bx bx-right-arrow-alt"></i>Human
                                Resources</a>
                        </li>
                    </ul>
                </li>
                <li class="menu-label">Menu</li>
                <li>
                    <a href="#" onclick="menuInicio('inicio')">
                        <div class="parent-icon"><i class="bx bx-home"></i>
                        </div>
                        <div class="menu-title">Inicio</div>
                    </a>
                </li>
                <li>
                    <a href="#" onclick="menuInicio('peaje')">
                        <div class="parent-icon"><i class="bx bx-sticker"></i>
                        </div>
                        <div class="menu-title">Peaje</div>
                    </a>
                </li>
                <li>
                    <a href="#" onclick="menuInicio('turno')">
                        <div class="parent-icon"><i class="bx bx-table"></i>
                        </div>
                        <div class="menu-title">Gestion - Turno</div>
                    </a>
                </li>
                @if (Auth::user()->tipo == 1)
                    <li>
                        <a href="#" onclick="menuInicio('vehiculos')">
                            <div class="parent-icon"><i class="bx bx-car"></i>
                            </div>
                            <div class="menu-title">Vehiculos</div>
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="menuInicio('suscripcion')">
                            <div class="parent-icon"><i class="bx bx-rename"></i>
                            </div>
                            <div class="menu-title">Suscripción</div>
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="menuInicio('reporte')">
                            <div class="parent-icon"><i class="bx bxs-report"></i>
                            </div>
                            <div class="menu-title">Reportes</div>
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="menuInicio('conciliacion')">
                            <div class="parent-icon"><i class="bx bxs-report"></i>
                            </div>
                            <div class="menu-title">Conciliación </div>
                        </a>
                    </li>
                @endif
            </ul>
            <!--end navigation-->
        </div>
        <!--end sidebar wrapper -->
        <!--start header -->
        <header>
            <div class="topbar d-flex align-items-center">
                <nav class="navbar navbar-expand">
                    <div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
                    </div>

                    <div class="top-menu ms-auto">
                        <ul class="navbar-nav align-items-center">
                            <li class="nav-item mobile-search-icon">
                                <a class="nav-link" href="#"> <i class='bx bx-search'></i>
                                </a>
                            </li>
                            <li class="nav-item dropdown dropdown-large" hidden>
                                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#"
                                    role="button" data-bs-toggle="dropdown" aria-expanded="false"> <i
                                        class='bx bx-category'></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <div class="row row-cols-3 g-3 p-3">
                                        <div class="col text-center">
                                            <div class="app-box mx-auto bg-gradient-cosmic text-white"><i
                                                    class='bx bx-group'></i>
                                            </div>
                                            <div class="app-title">Teams</div>
                                        </div>
                                        <div class="col text-center">
                                            <div class="app-box mx-auto bg-gradient-burning text-white"><i
                                                    class='bx bx-atom'></i>
                                            </div>
                                            <div class="app-title">Projects</div>
                                        </div>
                                        <div class="col text-center">
                                            <div class="app-box mx-auto bg-gradient-lush text-white"><i
                                                    class='bx bx-shield'></i>
                                            </div>
                                            <div class="app-title">Tasks</div>
                                        </div>
                                        <div class="col text-center">
                                            <div class="app-box mx-auto bg-gradient-kyoto text-dark"><i
                                                    class='bx bx-notification'></i>
                                            </div>
                                            <div class="app-title">Feeds</div>
                                        </div>
                                        <div class="col text-center">
                                            <div class="app-box mx-auto bg-gradient-blues text-dark"><i
                                                    class='bx bx-file'></i>
                                            </div>
                                            <div class="app-title">Files</div>
                                        </div>
                                        <div class="col text-center">
                                            <div class="app-box mx-auto bg-gradient-moonlit text-white"><i
                                                    class='bx bx-filter-alt'></i>
                                            </div>
                                            <div class="app-title">Alerts</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item dropdown dropdown-large" hidden>
                                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative"
                                    href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="alert-count">7</span>
                                    <i class='bx bx-bell'></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="javascript:;">
                                        <div class="msg-header">
                                            <p class="msg-header-title">Notifications</p>
                                            <p class="msg-header-clear ms-auto">Marks all as read</p>
                                        </div>
                                    </a>
                                    <div class="header-notifications-list">
                                    </div>
                                    <a href="javascript:;">
                                        <div class="text-center msg-footer">View All Notifications</div>
                                    </a>
                                </div>
                            </li>
                            <li class="nav-item dropdown dropdown-large" hidden>
                                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative"
                                    href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="alert-count">8</span>
                                    <i class='bx bx-comment'></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="javascript:;">
                                        <div class="msg-header">
                                            <p class="msg-header-title">Mensajes</p>
                                        </div>
                                    </a>
                                    <div class="header-message-list" hidden>
                                    </div>
                                    <a href="javascript:;">
                                        <div class="text-center msg-footer">View All Messages</div>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="user-box dropdown">
                        <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('images/avatars/user.png') }}" class="user-img" alt="user avatar">

                            <div class="user-info ps-3">
                                <p class="user-name mb-0">{{ Auth::user()->CodUser }}</p>
                                <p class="designattion mb-0 nombreUsuario">{{ Auth::user()->name }}</p>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="javascript:;"><i
                                        class="bx bx-user"></i><span>Perfil</span></a>
                            </li>
                            <li>
                                <div class="dropdown-divider mb-0"></div>
                            </li>
                            <li><a class="dropdown-item" href="#"
                                    onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();"><i
                                        class='bx bx-log-out-circle'></i><span>Salir</span>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        style="display: none;">
                                        {{ csrf_field() }}
                                    </form>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>
        <!--end header -->
        <!--start page wrapper -->
        <div class="page-wrapper" id="pag-content">
            <div class="page-content">
                <h1 style="text-align: center">SISTEMA DE PEAJE - NAABOL</h1>
            </div>
        </div>
        <!--end page wrapper -->
        <!--start overlay-->
        <div class="overlay toggle-icon"></div>
        <!--end overlay-->
        <!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i
                class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->
        <footer class="page-footer">
            <p class="mb-0">NAABOL | Sistema para la gestion de datos en PEAJE</p>
        </footer>
    </div>
    <!--end wrapper-->
    <!--start switcher-->
    <div class="switcher-wrapper">
        <div class="switcher-btn"> <i class='bx bx-cog bx-spin'></i>
        </div>
        <div class="switcher-body">
            <div class="d-flex align-items-center">
                <h5 class="mb-0 text-uppercase">Configuración de Entorno</h5>
                <button type="button" class="btn-close ms-auto close-switcher" aria-label="Close"></button>
            </div>
            <hr />
            <h6 class="mb-0">Estilos</h6>
            <hr />
            <div class="d-flex align-items-center justify-content-between">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="lightmode">
                    <label class="form-check-label" for="lightmode">Luz</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="darkmode">
                    <label class="form-check-label" for="darkmode">Oscuco</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="semidark" checked>
                    <label class="form-check-label" for="semidark">50/50</label>
                </div>
            </div>
            <hr />
            <div class="form-check">
                <input class="form-check-input" type="radio" id="minimaltheme" name="flexRadioDefault">
                <label class="form-check-label" for="minimaltheme">Minimalista</label>
            </div>
            <hr />
            <h6 class="mb-0">Color de Cabezera</h6>
            <hr />
            <div class="header-colors-indigators">
                <div class="row row-cols-auto g-3">
                    <div class="col">
                        <div class="indigator headercolor1" id="headercolor1"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor2" id="headercolor2"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor3" id="headercolor3"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor4" id="headercolor4"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor5" id="headercolor5"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor6" id="headercolor6"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor7" id="headercolor7"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor8" id="headercolor8"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        window.CSRF_TOKEN = '{{ csrf_token() }}';
    </script>
    <!--end switcher-->
    <!-- Bootstrap JS -->

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <!--plugins-->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <!--notification js -->
    <script src="plugins/notifications/js/lobibox.min.js"></script>
    <script src="plugins/notifications/js/notifications.min.js"></script>
    <script src="plugins/notifications/js/notification-custom-script.js"></script>
    <script src="plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="plugins/chartjs/chart.min.js"></script>

    <script src="plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="plugins/jquery.easy-pie-chart/jquery.easypiechart.min.js"></script>
    <script src="plugins/sparkline-charts/jquery.sparkline.min.js"></script>
    <script src="plugins/jquery-knob/excanvas.js"></script>
    <script src="plugins/jquery-knob/jquery.knob.js"></script>

    <script src="plugins/apexcharts-bundle/js/apexcharts.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> --}}













    <script>
        $(document).ready(function() {
            $('#example').DataTable();
        });
    </script>

    <script>
        $(document).ready(function() {
            var table = $('#example2').DataTable({
                lengthChange: false,
                buttons: ['copy', 'excel', 'pdf', 'print']
            });

            table.buttons().container()
                .appendTo('#example2_wrapper .col-md-6:eq(0)');
        });
    </script>
    <!--app JS-->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('Sys/js/funInit.js') }}"></script>
    <script src="{{ asset('Sys/js/api.js') }}"></script>
    <script src="{{ asset('Sys/js/conciFac.js') }}"></script>
    {{-- <script src="{{asset('sonner/resources/js/funInit.js')}}"></script> --}}

</body>

</html>
