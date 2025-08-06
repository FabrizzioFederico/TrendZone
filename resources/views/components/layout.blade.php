<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ url('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <title> {{ $title ?? '' }} :: TrendZone</title>
</head>

<body>
    <header class="sticky-top bg-white shadow-sm">
        <div class="infinite-marquee-js bg-black">
            <div class="marquee-container">
                <div class="marquee-text text-white">
                    3 cuotas sin monto mínimo - 6 cuotas en compras superiores a $150.000 - CUOTA SIMPLE / Envíos Gratis
                    en compras mayores a $150.000 / 15% de descuento pagando con transferencia Bancaria
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-light bg-white py-2">
            <div class="container">

                <a class="navbar-brand me-5" href="{{ route('home') }}">
                    <h1 class="h4 mb-0 fw-bold">TREND<span class="text-primary">ZONE</span></h1>
                </a>


                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarTrendZone">
                    <span class="navbar-toggler-icon"></span>
                </button>


                <div class="collapse navbar-collapse" id="navbarTrendZone">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item px-2">
                            <x-nav-link route="products.index"> Destacados </x-nav-link>
                        </li>

                        <li class="nav-item px-2">
                            <x-nav-link route="about"> Acerca de Nosotros </x-nav-link>
                        </li>

                        @auth
                            @if (auth()->user()->role === 'admin')
                                <li class="nav-item px-2">
                                    <x-nav-link route="products.admin">
                                        Listado de Productos
                                    </x-nav-link>
                                </li>
                            @endif
                        @endauth

                        @auth
                            @if (auth()->user()->role === 'admin')
                                <li class="nav-item px-2">
                                    <x-nav-link route="users.admin">
                                        Listado de Usuarios
                                    </x-nav-link>
                                </li>
                            @endif
                        @endauth

                        @auth
                            @if (auth()->user()->role === 'admin' || auth()->user()->role === 'user')
                                <li class="nav-item px-2">
                                    <x-nav-link route="users.profile">
                                        Editar Perfil
                                    </x-nav-link>
                                </li>
                            @endif
                        @endauth

                        @auth
                            <li class="nav-item">
                                <form action="{{ route('auth.logout') }}" method="post">
                                    @csrf
                                    <button type="submit" class="nav-link">
                                        {{ auth()->user()->email }} (Cerrar Sesion)
                                    </button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item">
                                <x-nav-link route="auth.login">
                                    Iniciar Sesión
                                </x-nav-link>
                            </li>
                        @endauth

                        @auth
                        <li class="nav-item px-2">
                            <x-nav-link route="cart.index">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-cart">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                    <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                    <path d="M17 17h-11v-14h-2" />
                                    <path d="M6 5l14 1l-1 7h-13" />
                                </svg> ({{ count(session()->get('cart', [])) }})
                            </x-nav-link>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @if (session()->has('feedback.message'))
            <div class="alert alert-{{ session()->get('feedback.type', 'success') }} m-3">
                {!! session()->get('feedback.message') !!}
            </div>
        @endif
        {{ $slot }}
    </main>

    <footer class="bg-black py-5">
        <div class="container">

            <div class="row mb-5">
                <div class="col-md-3 col-6 mb-4">
                    <h5 class="text-white fw-bold mb-3">AYUDA</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Estado del
                                pedido</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Envíos y
                                entregas</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Devoluciones</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Opciones de
                                pago</a></li>
                    </ul>
                </div>

                <div class="col-md-3 col-6 mb-4">
                    <h5 class="text-white fw-bold mb-3">SOBRE NOSOTROS</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Noticias</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Trabaja con
                                nosotros</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Inversores</a></li>
                    </ul>
                </div>

                <div class="col-md-3 col-6 mb-4">
                    <h5 class="text-white fw-bold mb-3">LEGAL</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Términos y
                                condiciones</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Política de
                                privacidad</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Cookies</a></li>
                    </ul>
                </div>

                <div class="col-md-3 col-6 mb-4">
                    <h5 class="text-white fw-bold mb-3">CONTACTO</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="mailto:trendzone@support.com"
                                class="text-white text-decoration-none">trendzone@support.com</a></li>
                        <li class="mb-2"><a href="tel:08001234567"
                                class="text-white text-decoration-none">0800-123-4567</a></li>
                        <li class="mt-3">
                            <div class="d-flex gap-3">
                                <a href="#" class="text-white"><svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" width="24" height="24"
                                        stroke-width="2">
                                        <path
                                            d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3">
                                        </path>
                                    </svg></a>
                                <a href="#" class="text-white"><svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" width="24" height="24"
                                        stroke-width="2">
                                        <path
                                            d="M4 4m0 4a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z">
                                        </path>
                                        <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"></path>
                                        <path d="M16.5 7.5l0 .01"></path>
                                    </svg></a>
                                <a href="#" class="text-white"><svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" width="24" height="24"
                                        stroke-width="2">
                                        <path d="M4 4l11.733 16h4.267l-11.733 -16z"></path>
                                        <path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"></path>
                                    </svg></a>
                                <a href="#" class="text-white"><svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                                        <path
                                            d="M18 3a5 5 0 0 1 5 5v8a5 5 0 0 1 -5 5h-12a5 5 0 0 1 -5 -5v-8a5 5 0 0 1 5 -5zm-9 6v6a1 1 0 0 0 1.514 .857l5 -3a1 1 0 0 0 0 -1.714l-5 -3a1 1 0 0 0 -1.514 .857z">
                                        </path>
                                    </svg></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-top pt-4">
                <div class="d-md-flex justify-content-between align-items-center">
                    <div class="mb-3 mb-md-0">
                        <span class="text-white small">© 2023 TrendZone, Inc. Todos los derechos reservados</span>
                    </div>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white text-decoration-none small">Guía de talles</a>
                        <a href="#" class="text-white text-decoration-none small">Términos de venta</a>
                        <a href="#" class="text-white text-decoration-none small">Mapa del sitio</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ url('js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ url('js/swiper.js') }}"></script>
    <script src="{{ url('js/marquee.js') }}"></script>
    <script src="{{ url('js/carousel.js') }}"></script>
</body>

</html>
