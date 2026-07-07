<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
<style>

body{
    background: linear-gradient(135deg,#ffe4ef,#fff8fb);
}

.text-pink{
    color:#d81b60;
}

.btn-pink{
    background:#e91e63;
    color:white;
}

.btn-pink:hover{
    background:#d81b60;
    color:white;
}

.card{
    border:none;
}
body{
    background: linear-gradient(135deg,#ffe6f1,#fff7fb);
}

.text-pink{
    color:#d81b60;
}

.btn-pink{
    background:#e91e63;
    color:white;
    border:none;
}

.btn-pink:hover{
    background:#c2185b;
    color:white;
}

.form-control{
    border:2px solid #ffd1e6;
}

.form-control:focus{
    border-color:#e91e63;
    box-shadow:0 0 12px rgba(233,30,99,.25);
}

.card{
    border-radius:30px;
}
</style>
</head>
<body>

<div id="app">

    @auth

    <div class="d-flex">

        @include('layouts.sidebar')

        <div class="flex-grow-1">


                <div class="welcome-card">

                    <div class="d-flex justify-content-between align-items-center">

                        <!-- Bagian kiri -->
                        <div class="d-flex align-items-center">

                            <div class="welcome-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="ms-3">

                                <h2>
                                    Halo, {{ auth()->user()->name }} 👋
                                </h2>

                                <p>
                                    Selamat datang di Sistem Manajemen
                                    <br>
                                    <span>Sanggar Tari Srikandi</span>
                                </p>

                            </div>

                        </div>

                        <!-- Bagian kanan -->
                        <div class="d-flex align-items-center">

                    <div class="date-icon me-3">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div>

                        <h5 class="mb-2 fw-bold">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </h5>

                        <div class="time-text">

                            <i class="bi bi-clock-fill"></i>

                            {{ now()->format('H:i') }} WIB

                        </div>

                    </div>

                </div>

                    </div>

                </div>

            <main class="p-4">
                @yield('content')
            </main>

        </div>

    </div>

    @else

        <main class="py-4">
            @yield('content')
        </main>

    @endauth

</div>

</body>
</html>
