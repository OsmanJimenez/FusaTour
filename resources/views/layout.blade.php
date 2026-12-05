<!DOCTYPE html>
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0" />
    <title> @yield('meta-title', config('app.name')) FusaTour</title>
    <meta name="description" content="Fusatour es una Aplicación turística sobre Fusagasugá la cual ofrece un catálogo de lugares de esparcimiento y entretenimiento con información relevante." />
    <meta name="author" content="Osman Armando Jimenez Cortes"/>
    <meta name="keywords" content="Fusagasugá, fusagasuga clima, viajar a fusagasuga, fusagasuga"/>
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/assets/images/icons/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    
    <!-- CORE CSS FRAMEWORK - START -->
    
    <link href="/assets/css/style.css" type="text/css" rel="stylesheet" media="all" id="main-style" />
    <link href="/assets/css/Estilos.min.css"  type="text/css" rel="stylesheet" media="all" />
    <link id="theme" href="/assets/css/style-2.css" type="text/css" rel="stylesheet" media="all" id="main-style" />
    <link href="/assets/css/styles.css" type="text/css" rel="stylesheet" media="all" />
    <!-- CORE CSS TEMPLATE - END  -->

    @laravelPWA
</head>

<!-- BEGIN BODY -->

<body class="html" data-header="light" data-footer="dark" data-header_align="center" data-menu_type="left"
    data-menu="light" data-menu_icons="on" data-footer_type="left" data-site_mode="light" data-footer_menu="show"
    data-footer_menu_style="light" href="light">

    <!-- START navigation -->
    <nav class="fixedtop topbar navigation" role="navigation">
        <div class="nav-wrapper container">
            <a aria-label="FusaTour" id="logo-container" href="/" class=" brand-logo ">FUSATOUR</a>
            <div href="#" data-target="" class="waves-effect waves-circle navicon back-button htmlmode show-on-large ">
                <i class="mdi mdi-chevron-left" data-page=""></i>
            </div>
            <a href="{{ route('pages.escaner') }}" aria-label="Escaner" data-target="Escaner" data-caption="Escaner FusaTour"
                class="waves-effect waves-circle navicon right sidenav-trigger show-on-large pulse">
                <i class="mdi mdi-camera"></i>
            </a>
            <div href="#" data-target="" id="theme-toggle"
                class="waves-effect waves-circle navicon right nav-site-mode show-on-large">
                <i class="mdi mdi-brightness-6 mdi-transition1"></i>
            </div>
        </div>
    </nav>
    <!-- END navigation -->

    <!-- CONTENT - START -->
    @yield('content')
    <!--  CONTENT - END -->

    <!-- FOOTER CREDIT - START -->
    <footer class="fusatour-copyright" style="text-align: center; padding: 16px 12px 76px; font-size: 0.82rem; opacity: 0.8;">
        © {{ date('Y') }} FusaTour · Desarrollado por
        <a href="https://osmanjimenez.dev" target="_blank" rel="noopener noreferrer" style="font-weight: 600; text-decoration: underline;">Osman Jiménez</a>
    </footer>
    <!-- FOOTER CREDIT - END -->

    <!-- BUTTONUP - START -->
    <div class="backtotop">
        <button class="btn-floating btn primary-bg">
            <i class="mdi mdi-chevron-up"></i>
        </button>
    </div>
    <!--  BUTTONUP - END -->

    <!-- TABS - START -->
    <div class="footer-menu">
        <ul>

            <li>
                <a href="{{ route('pages.inicio') }}" aria-label="Inicio" class=" {{ request()->routeIs('pages.inicio') ? 'active' : '' }}" data-caption="Fusatour Inicio">
                    <i class="mdi mdi-home"></i>
                    <span>Inicio</span>
                </a>
            </li>

            <li>
                <a aria-label="Categorias" href="{{ route('pages.categorias') }}"
                    class=" {{ request()->routeIs('pages.categorias') ? 'active' : '' }}">
                    <i class="mdi mdi-cards"></i>
                    <span>Categorias</span>
                </a>
            </li>

            <li>
                <a aria-label="Descubrir" href="{{ route('pages.descubrir') }}"
                    class=" {{ request()->routeIs('pages.descubrir') ? 'active' : '' }}">
                    <i class="mdi mdi-trophy"></i>
                    <span>Ranking</span>
                </a>
            </li>

            <li>
                <a aria-label="Actividades" href="{{ route('pages.actividades') }}"
                    class=" {{ request()->routeIs('pages.actividades') ? 'active' : '' }}">
                    <i class="mdi mdi-airballoon"></i>
                    <span>Actividades</span>
                </a>
            </li>

            <li>
                <a aria-label="Perfil" href="{{ route('pages.perfil') }}" class=" {{ request()->routeIs('pages.perfil') ? 'active' : '' }}">
                    <i class="mdi mdi-account-circle"></i>
                    <span>Perfil</span>
                </a>
            </li>

        </ul>
    </div>
    <!--  TABS - END -->

    <!-- CORE JS FRAMEWORK - START -->
    <script src="/assets/js/jquery-2.2.4.min.js"></script>
    <script src="/assets/js/materialize.js"></script>
    <script src="/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js" defer></script>
    <!-- CORE JS FRAMEWORK - END -->

    <!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - START -->
    <script type="text/javascript">
        $(document).ready(function () {

            $(".carousel-fullscreen.carousel-slider").carousel({
                fullWidth: true,
                indicators: true
            });
            setTimeout(autoplay, 3500);

            function autoplay() {
                $(".carousel").carousel("next");
                setTimeout(autoplay, 3500);
            }
            $(".slider3").slider({
                indicators: false,
                height: 200,
            });

            $(".modal").modal();
        });

        // Dark Mode
        document.addEventListener('DOMContentLoaded', () => {

            const themeStylesheet = document.getElementById('theme');
            const storedTheme = localStorage.getItem('theme');

            if (storedTheme) {
                themeStylesheet.href = storedTheme;
            }

            const themeToggle = document.getElementById('theme-toggle');

            themeToggle.addEventListener('click', () => {
                // if it's light -> go dark
                if (themeStylesheet.href.includes('2')) {
                    themeStylesheet.href = '/assets/css/style-dark.css';
                } else {
                    // if it's dark -> go light
                    themeStylesheet.href = '/assets/css/style-2.css';
                }
                // save the preference to localStorage
                localStorage.setItem('theme', themeStylesheet.href)
            })
        });

        // Por si pongo Preloader
        document.addEventListener("DOMContentLoaded", function () {
            $('.preloader-background').delay(10).fadeOut('slow');
        });

        // Ayuda de Accesibilidad
        var fontSize = 1,
            factor = 0.1;

        $('#aumentar').on('click', function () {
            fontSize = fontSize + factor;
            $('.contenedor').css({
                "font-size": fontSize + 'em'
            });
        });

        $('#disminuir').on('click', function () {
            fontSize = fontSize - factor;
            $('.contenedor').css({
                "font-size": fontSize + 'em'
            });
        });

        $('#reset').on('click', function () {
            fontSize = 1;
            $('.contenedor').css({
                "font-size": fontSize + 'em'
            });
        });

    </script>

</body>
<!-- END BODY -->

</html>
