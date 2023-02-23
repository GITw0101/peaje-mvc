<!DOCTYPE html>
<html lang="en" dir="ltr">


<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    <meta content="Start your development with a Dashboard for Bootstrap 4." name="description">
    <meta content="Spruko" name="author">

    <!-- Title -->
    <title>Ansta - Responsive Multipurpose Admin Dashboard Template</title>

    <!-- Favicon -->
    <link href="assets/img/brand/favicon.png" rel="icon" type="image/png">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">

    <!-- Icons -->
    <link href="{{ asset('sonner/resources/template/assets/css/icons.css') }}" rel="stylesheet">

    <!--Bootstrap.min css-->
    <link rel="stylesheet"
        href="{{ asset('sonner/resources/template/assets/plugins/bootstrap/css/bootstrap.min.css') }}">

    <!-- Dashboard CSS -->
    <link href="{{ asset('sonner/resources/template/assets/css/dashboard.css') }}" rel="stylesheet" type="text/css">

    <!-- Tabs CSS -->
    <link href="{{ asset('sonner/resources/template/assets/plugins/tabs/style.css') }}" rel="stylesheet"
        type="text/css">

    <!-- Custom scroll bar css-->
    <link href="{{ asset('sonner/resources/template/assets/plugins/customscroll/jquery.mCustomScrollbar.css') }}"
        rel="stylesheet" />

    <!-- Sidemenu Css -->
    <link href="{{ asset('sonner/resources/template/assets/plugins/toggle-sidebar/css/sidemenu.css') }}"
        rel="stylesheet">

</head>

<body class="app sidebar-mini rtl">
    <div id="global-loader"></div>
    <div class="page">
        <div class="page-main">
            <!-- Sidebar menu-->
            <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
            <aside class="app-sidebar ">
                <div class="sidebar-img">
                    <a class="navbar-brand" href="#"><img alt="..." class="navbar-brand-img main-logo"
                            src="{{ asset('sonner/resources/template/assets/img/brand/LOGO_NAABOL_0.jpg') }}"> <img
                            alt="..." class="navbar-brand-img logo"
                            src="{{ asset('sonner/resources/template/assets/img/brand/LOGO_NAABOL_0.jpg') }}"></a>
                    <ul class="side-menu">
                        <li>
                            <a class="side-menu__item" href="#" ><i
                                    class="side-menu__icon fa fa-home"></i><span
                                    class="side-menu__label">Inicio</span></a>
                        </li><li>
                            <a class="side-menu__item" href="#" onclick="showViewMenu('tarifa')"><i
                                    class="side-menu__icon fa fa-th"></i><span
                                    class="side-menu__label">Facturar</span></a>
                        </li>
                        <li>
                            <a class="side-menu__item" href="#"><i
                                    class="side-menu__icon fas fa-torah"></i><span
                                    class="side-menu__label">Estado PostPagos</span></a>
                        </li>
                        <li>
                            <a class="side-menu__item" href="#"><i
                                    class="side-menu__icon fas fa-signal"></i><span
                                    class="side-menu__label">Reportes</span></a>
                        </li>
                       
                        <li class="slide">
                            <a class="side-menu__item active" data-toggle="slide" href="#"><i
                                    class="side-menu__icon  fas fa-cogs"></i><span
                                    class="side-menu__label">Parametros</span><i class="angle fa fa-angle-right"></i></a>
                            <ul class="slide-menu">
                                <li>
                                    <a class="slide-item" href="#">Empresas</a>
                                </li>
                                <li>
                                    <a class="slide-item" href="#">Vehiculos</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </aside>
            <!-- Sidebar menu-->

            <!-- app-content-->
            <div class="app-content ">
                <div class="side-app">
                    <div class="main-content">
                        <div class="p-2 d-block d-sm-none navbar-sm-search">
                            <!-- Form -->
                            <form class="navbar-search navbar-search-dark form-inline ml-lg-auto">
                                <div class="form-group mb-0">
                                    <div class="input-group input-group-alternative">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div><input class="form-control" placeholder="Search" type="text">
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Top navbar -->
                        <nav class="navbar navbar-top  navbar-expand-md navbar-dark" id="navbar-main">
                            <div class="container-fluid">
                                <a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-toggle="sidebar"
                                    href="#"></a>
                                <!-- Brand -->
                                <a class="navbar-brand pt-0 d-md-none" href="index-2.html">
                                    <img src="assets/img/brand/logo-light.png" class="navbar-brand-img"
                                        alt="...">
                                </a>
                                <!-- User -->
                                <ul class="navbar-nav align-items-center ">
                                    <li class="nav-item d-none d-md-flex">
                                        <div class="dropdown d-none d-md-flex mt-2 ">
                                            <a class="nav-link full-screen-link pl-0 pr-0"><i
                                                    class="fe fe-maximize-2 floating " id="fullscreen-button"></i></a>
                                        </div>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a aria-expanded="false" aria-haspopup="true" class="nav-link pr-md-0"
                                            data-toggle="dropdown" href="#" role="button">
                                            <div class="media align-items-center">
                                                <span class="avatar avatar-sm rounded-circle"><img
                                                        alt="Image placeholder"
                                                        src="{{ asset('sonner/resources/template/assets/img/faces/female/33.png') }}"></span>
                                                <div class="media-body ml-2 d-none d-lg-block">
                                                    <span class="mb-0 ">Nombre Usuario</span>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                                            <div class=" dropdown-header noti-title">
                                                <h6 class="text-overflow m-0">Bienvenido!</h6>
                                            </div>
                                            <a class="dropdown-item" href="#"><i class="ni ni-single-02"></i>
                                                <span>Perfin</span></a>
                                            <a class="dropdown-item" href="#"><i
                                                    class="ni ni-settings-gear-65"></i> <span>Configuración</span></a>
                                            <a class="dropdown-item" href="#"><i class="ni ni-support-16"></i>
                                                <span>Soporte</span></a>
                                            <div class="dropdown-divider"></div><a class="dropdown-item"
                                                href="login.html"><i class="ni ni-user-run"></i>
                                                <span>Salir</span></a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <!-- Top navbar-->

                        <!-- Page content -->
                        <div class="container-fluid pt-8" id="containerSis">
                            <div class="row row-deck">
                                <div class="col-xl-12">
                                    <div class="card shadow">
                                        <div class="card-header bg-transparent">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    {{-- <h6 class="text-uppercase text-light ls-1 mb-1">Details</h6> --}}
                                                    <h2 class="mb-0">Resumen</h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">

                                                <div class="col-sm-6 col-lg-3 col-xl-3">
                                                    <div class="card socailicons twitter1">
                                                        <div class="card-body  mb-0">
                                                            <small class="social-title">Usuarios</small>
                                                            <h3 class="text-xxl text-white  mb-0">21,754</h3>
                                                            <i class="fab fe fe-user-plus"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-lg-3 col-xl-3">
                                                    <div class="card socailicons google-plus1">
                                                        <div class="card-body  mb-0">
                                                            <small class="social-title">Empresas</small>
                                                            <h3 class="text-xxl text-white  mb-0">3,256</h3>
                                                            <i class="fab fas fa-city"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-lg-3 col-xl-3">
                                                    <div class="card socailicons facebook-like1 mb-sm-0">
                                                        <div class="card-body  mb-0">
                                                            <small class="social-title">Peaje</small>
                                                            <h3 class="text-xxl text-white  mb-0">86,258</h3>
                                                            <i class="fab fe fe-chevrons-right"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-lg-3 col-xl-3">
                                                    <div class="card socailicons pinterest1 mb-0">
                                                        <div class="card-body  mb-0">
                                                            <small class="social-title">Vehiculos</small>
                                                            <h3 class="text-xxl text-white mb-0">2,175</h3>
                                                            <i class="fab fas fa-car-side"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- app-content-->
        </div>
    </div>
    <!-- Back to top -->
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- Ansta Scripts -->

    <!-- Core -->
    <script src="{{ asset('sonner/resources/template/assets/plugins/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/js/popper.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/chart-circle/circle-progress.min.js') }}"></script>

    <!-- Optional JS -->
    <script src="{{ asset('sonner/resources/template/assets/plugins/chart.js/dist/Chart.min.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/chart.js/dist/Chart.extension.js') }}"></script>

    <!-- Fullside-menu Js-->
    <script src="{{ asset('sonner/resources/template/assets/plugins/toggle-sidebar/js/sidemenu.js') }}"></script>

    <!-- Custom scroll bar Js-->
    <script
        src="{{ asset('sonner/resources/template/assets/plugins/customscroll/jquery.mCustomScrollbar.concat.min.js') }}">
    </script>

    <!-- flot JS -->
    <script src="{{ asset('sonner/resources/template/assets/plugins/chart-flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/chart-flot/jquery.flot.fillbetween.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/chart-flot/jquery.flot.pie.js') }}"></script>

    <!-- Highcharts JS -->
    <script src="{{ asset('sonner/resources/template/assets/plugins/highcharts/highcharts.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/highcharts/exporting.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/highcharts/export-data.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/highcharts/boost.js') }}"></script>

    <!-- peitychart -->
    <script src="{{ asset('sonner/resources/template/assets/plugins/peitychart/jquery.peity.min.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/plugins/peitychart/peitychart.init.js') }}"></script>

    <!-- Ansta JS -->
    <script src="{{ asset('sonner/resources/template/assets/js/dashboard-social.js') }}"></script>
    <script src="{{ asset('sonner/resources/template/assets/js/custom.js') }}"></script>
	<!-- App funciones -->
	<script src="{{ asset('sonner/resources/js/inicio.js')}}"></script>
	<script src="{{ asset('sonner/resources/js/tarifa_1.js')}}"></script>

</body>


</html>
