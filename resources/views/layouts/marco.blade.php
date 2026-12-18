{{-- Layout único del CRM (Bootstrap 5). Todo se sirve desde public/vendor: sin CDN ni fuentes de terceros. --}}
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>ay_cer · CRM Tile Peak</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Tipografía Inter, Bootstrap 5.3 y Bootstrap Icons -->
        <link rel="stylesheet" href="{{asset('vendor/inter/inter.css')}}"/>
        <link rel="stylesheet" href="{{asset('vendor/bootstrap-5.3.3/css/bootstrap.min.css')}}"/>
        <link rel="stylesheet" href="{{asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css')}}"/>
        <link rel="stylesheet" type="text/css" href="{{asset('css/jquery.dataTables.min.css')}}"/><!-- CSS de los Datatables -->
        <link rel="stylesheet" type="text/css" href="{{asset('css/bootstrap-datepicker.css')}}"/><!-- CSS de los Datepickers -->
        <link rel="stylesheet" type="text/css" href="{{asset('css/custom.css')}}?v=3.2"/>

        <link rel="shortcut icon" href="{{asset('images/favicon.ico')}}?v=tilepeak" type="image/x-icon">

        <script src="{{asset('js/jquery-3.1.1.min.js')}}"></script>
        <script src="{{asset('vendor/bootstrap-5.3.3/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('js/functions.js')}}"></script>
        <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('js/datatables_sum.js')}}"></script>
        <script src="{{asset('js/datagrids.js')}}"></script>
        <script src="{{asset('js/bootstrap-datepicker.js')}}"></script>
        <script src="{{asset('js/calendarios.js')}}"></script>

    </head>

    <body>
        <input type="hidden" name="csrf-token" value="{{ csrf_token() }}">
        <header class="top-brand-bar">
            <div class="container">
                <div class="brand-bar-inner">
                    <div id="header-left">
                        <a href="{{ Auth::check() ? url('/inicio') : url('/') }}" class="brand-logo-link">
                            <img src="{{asset('images/logo-tilepeak.png')}}" alt="Tile Peak">
                        </a>
                    </div>
                    <div id="header-right">
                        @if(Auth::check())
                            <div class="header-session-badges">
                                @if(!empty(Auth::user()->gestora))
                                    <span class="session-pill"><i class="bi bi-briefcase"></i> {{ strtoupper(Auth::user()->gestora) }}</span>
                                @endif
                                @if(!empty(Auth::user()->ejercicio))
                                    <span class="session-pill session-pill-accent"><i class="bi bi-calendar3"></i> {{ strtoupper(Auth::user()->ejercicio) }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <main class="app-main-content">
            @yield('content')
        </main>

        <footer class="app-footer">
            <div class="container">
                <div class="app-footer-bar">
                    <div class="footer-col-left">
                        &copy;{{ date('Y') }} Amplya, S.L. &middot; Versión 2.0
                    </div>
                    <div class="footer-col-center">
                        <a href="{{ url('/aviso_legal') }}">Aviso Legal</a>
                        <span class="footer-dot">&middot;</span>
                        <a href="{{ url('/politica_cookies') }}">Política de Cookies</a>
                    </div>
                    <div class="footer-col-right">
                        <span>Implementado con tecnología</span>
                        <img src="{{asset('images/logo-gsbase.png')}}" alt="Logotipo de gsBase | Sistema de Desarrollo" title="gsBase | Sistema de Desarrollo" class="footer-gsbase-logo">
                    </div>
                </div>
            </div>
        </footer>

        <script src="{{asset('js/list.min.js')}}"></script>
        <script src="{{asset('js/scripts.js')}}?v=2"></script>
        @auth
            @include('b2b._modal_cliente')
            <script src="{{asset('js/b2b.js')}}?v=2"></script>
        @endauth

    </body>

</html>
