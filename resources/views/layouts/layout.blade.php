
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/ico">

    <title>@yield('titulodoNavegador')</title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous"
    >

    <!-- DataTables CSS -->
    <link
        href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        href="{{ asset('layout/vendors/font-awesome/css/font-awesome.min.css') }}"
        rel="stylesheet"
    >

    <!-- Tema Gentelella -->
    <link
        href="{{ asset('layout/build/css/custom.min.css') }}"
        rel="stylesheet"
    >

    <!-- CSS Global -->
    <link href="{{ asset('css/global.css') }}" rel="stylesheet">

    <!-- CSS específico da página -->
    @yield('extra_styles')

    <style>
        /* Mantido conforme o layout original para preservar o menu */
        .nav {
            display: inline;
            flex-wrap: wrap;
            padding-left: 0;
            margin-bottom: 0;
            list-style: none;
        }

        .navbar {
            margin-bottom: 10px;
        }

        .profile_info {
            padding: 0;
            width: 100%;
            float: left;
        }

        .dropdown-menu > li > a:hover {
            background-image: none;
            background-color: #73879C;
            color: white;
        }

        .top_nav .dropdown-menu li a {
            float: left;
            width: 100%;
        }

        .nav-md ul.nav.child_menu li:after {
            border-left: 0;
        }
    </style>

</head>

<body class="nav-md">

    <div class="container body" style="max-width: 100%;">

        <div class="main_container">

            <!-- MENU LATERAL -->
            <div class="col-md-3 left_col">

                <div class="left_col scroll-view">

                    <div class="navbar nav_title" style="border: 0;">
                        <a href="/pacienteDoDia" class="site_title">
                            <i class="fa fa-home"></i>
                            <span>Clínica Prontorim</span>
                        </a>
                    </div>

                    <div class="clearfix"></div>

                    <!-- Informações do perfil -->
                    <div class="profile clearfix"></div>

                    <!-- Menu -->
                    <div
                        id="sidebar-menu"
                        class="main_menu_side hidden-print main_menu"
                    >

                        <div class="menu_section">

                            <ul
                                class="nav side-menu"
                                style="display: inline; flex-wrap: wrap; padding-left: 0; margin-bottom: 0; list-style: none;"
                            >

                                <li>
                                    <a>
                                        <i class="fa fa-edit"></i>
                                        Paciente
                                        <span class="fa fa-chevron-down"></span>
                                    </a>

                                    <ul class="nav child_menu">
                                        <li>
                                            <a href="/paciente">Pacientes</a>
                                        </li>
                                    </ul>
                                </li>

                                <li>
                                    <a>
                                        <i class="fa fa-desktop"></i>
                                        Painel
                                        <span class="fa fa-chevron-down"></span>
                                    </a>

                                    <ul class="nav child_menu">
                                        <li>
                                            <a href="/painel">Painel</a>
                                        </li>
                                    </ul>
                                </li>

                            </ul>

                        </div>

                    </div>
                    <!-- Fim do menu -->

                </div>

            </div>
            <!-- FIM MENU LATERAL -->


            <!-- MENU SUPERIOR -->
            <div class="top_nav">

                <div class="nav_menu">

                    <div class="nav toggle">
                        <a id="menu_toggle">
                            <i class="fa fa-bars"></i>
                        </a>
                    </div>

                    <label>
                        <h3>@yield('tituloPagina')</h3>
                    </label>

                    <ul class="nav" style="float: right;">

                        <li class="nav-item dropdown">

                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                id="navbarScrollingDropdown"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                {{ Auth::user()->name }}
                            </a>

                            <ul
                                class="dropdown-menu"
                                aria-labelledby="navbarScrollingDropdown"
                            >
                                <li>
                                    <a
                                        href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    >
                                        Sair
                                    </a>

                                    <form
                                        id="logout-form"
                                        action="{{ route('logout') }}"
                                        method="POST"
                                        style="display: none;"
                                    >
                                        @csrf
                                    </form>
                                </li>
                            </ul>

                        </li>

                    </ul>

                </div>

            </div>
            <!-- FIM MENU SUPERIOR -->


            <!-- CONTEÚDO -->
            <div class="right_col" role="main">

                <div>
                    @yield('body')
                </div>

            </div>
            <!-- FIM CONTEÚDO -->

        </div>

    </div>


    <!-- CONTAINER GLOBAL DOS TOASTS -->
    <div
        id="toast-container"
        aria-live="polite"
        aria-atomic="true"
    ></div>


    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

    <!-- BOOTSTRAP 5 -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"
    ></script>

    <!-- BOOTSTRAP ORIGINAL DO GENTELELLA -->
    <script src="{{ asset('layout/vendors/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <!-- DATATABLES -->
    <script src="{{ asset('js/jquery.dataTables.js') }}"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <!-- JAVASCRIPT DO GENTELELLA -->
    <script src="{{ asset('layout/build/js/custom.min.js') }}"></script>

    <!-- JAVASCRIPT GLOBAL -->
    <script src="{{ asset('js/global.js') }}"></script>


    <!-- INICIALIZAÇÃO DAS TABELAS -->
    <script>
        $(document).ready(function () {

            /*
             * TABELA DE PACIENTES DO DIA
             */
            if (
                $("#lista-pacientes-hoje").length &&
                !$.fn.DataTable.isDataTable("#lista-pacientes-hoje")
            ) {

                var tabelaHoje = $("#lista-pacientes-hoje").DataTable({

                    scrollY: "22em",
                    scrollCollapse: false,
                    paging: false,
                    info: false,

                    columnDefs: [
                        {
                            searchable: false,
                            orderable: false,
                            targets: 0
                        }
                    ]

                });

                tabelaHoje.on("order.dt search.dt", function () {

                    var i = 1;

                    tabelaHoje
                        .cells(null, 0, {
                            search: "applied",
                            order: "applied"
                        })
                        .every(function () {
                            this.data(i++);
                        });

                }).draw();

            }


            /*
             * TABELA DE PACIENTES
             */
            if (
                $("#lista-pacientes").length &&
                !$.fn.DataTable.isDataTable("#lista-pacientes")
            ) {

                $("#lista-pacientes").DataTable({

                    scrollY: "22em",
                    scrollCollapse: false,
                    paging: false,
                    info: false

                });

            }


            /*
             * AJUSTAR TABELA AO RECOLHER O MENU LATERAL
             */
            $(document).on("click", "#menu_toggle", function () {

                if (
                    $("#listar-usuario").length &&
                    $.fn.DataTable.isDataTable("#listar-usuario")
                ) {

                    $("#listar-usuario").DataTable().draw();

                }

            });

        });
    </script>


    <!-- JAVASCRIPT ESPECÍFICO DE CADA PÁGINA -->
    @yield('extra_scripts')

</body>
</html>
