<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/font-awesome/css/font-awesome.min.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        /* NAVBAR STYLE */
        .visitly-navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 9999;
            background: rgba(226, 229, 213, 0.75); /* soft olive-gray */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Center nav links */
        .nav-center {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Nav links look */
        .navbar .nav-link {
            color: var(--visitly-dark) !important;
            font-weight: 500;
            padding: 0 14px;
        }

        .navbar .nav-link:hover {
            color: var(--visitly-blue) !important;
        }

        .nav-link {
            color:#2E3B1F !important;
            font-weight:500;
        }
        .nav-link:hover {
            color:#5F7891 !important;
        }


        :root {
            --visitly-dark: #2d3626;
            --visitly-olive: #6b7a47;
            --visitly-blue: #5b758e;
            --visitly-cream: #e2e5d5;
            --visitly-slate: #94a1a6;
        }

        body { 
            background-color: #f8f9fa; 
            color: var(--visitly-dark); 
        }

        .navbar { 
            background-color: white !important; 
            border-bottom: 2px solid var(--visitly-cream); 
            position: sticky !important; top: 0 !important; 
            z-index: 1030 !important; 
        }
        .navbar-brand, .nav-link { 
            color: var(--visitly-dark) !important; 
            font-weight: 600; 
        }

        .navbar.visitly-navbar { 
             position: sticky !important;
             top: 0 !important; 
             z-index: 1030 !important; 
        }
        
        /* .hero-section {
            background: linear-gradient(rgba(45, 54, 38, 0.6), rgba(45, 54, 38, 0.6)), url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            border-radius: 15px;
            margin-bottom: 30px;
        } */

        .section-title { 
            border-left: 5px solid var(--visitly-olive); 
            padding-left: 15px; 
            margin-bottom: 25px; 
        }

        .card-travel { 
            border: none; 
            border-radius: 12px; 
            transition: transform 0.3s;
             overflow: hidden; 
             box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }

        .card-travel:hover { 
            transform: translateY(-5px); 
        }

        .card-travel img { 
            height: 180px; 
            object-fit: cover; 
            background-color: var(--visitly-slate); 
        }

        .btn-visitly { 
            background-color: var(--visitly-olive); 
            color: white;
            border: none; 
        }

        .btn-visitly:hover { 
            background-color: var(--visitly-dark); 
            color: white; 
        }

        .text-accent { 
            color: var(--visitly-blue); 
        }

        footer { 
            background-color: var(--visitly-dark);
             color: var(--visitly-cream);
             padding: 40px 0;
             margin-top: 50px; 
        }
    </style>
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md visitly-navbar shadow-sm">
            <div class="container position-relative">
                <!-- Logo -->
                <a class="navbar-brand fw-bold" href="{{ url('/home') }}" style="color:#2E3B1F;">
                    <img src="{{ asset('images/Visitlylogo2.png') }}" alt="Visitly Logo" style="height: 40px; width: auto;">
                </a>

                <!-- Mobile toggler -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Center links -->
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="{{ url('/home') }}">🌍 Visitly</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('destinations') }}">My Travel Bucketlist</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('categories') }}">Category List</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('reviews') }}">Reviews</a>
                        </li>
                    </ul>

                    <!-- Right side auth links -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
        <main>
            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @yield('modal')

                </div>

                </div>
            </div>
            </div>
        </main>
    </div>
    {{-- <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script> --}}
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/misc.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/todolist.js') }}"></script>
    <script src="{{ asset('js/jquery.cookie.js') }}"></script>
    <!-- endinject -->
</body>
</html>
