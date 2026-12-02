
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TK Islam Arrasyid</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #f8faf8;
            color: #333;
        }

        /* NAVBAR */
        .navbar-custom {
            background: linear-gradient(135deg, #198754, #157347);
        }

        .navbar-brand {
            letter-spacing: 0.3px;
        }

        .navbar-brand small {
            opacity: 0.85;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 4px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffc107 !important;
            transform: translateY(-1px);
        }

        .login-btn {
            border-radius: 20px;
            padding: 7px 18px;
            font-weight: 600;
        }

        /* CONTENT */
        main {
            min-height: 70vh;
        }

        /* CARD */
        .card {
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* FOOTER */
        .footer {
            background: linear-gradient(135deg, #198754, #145c3a);
            color: white;
            margin-top: 60px;
        }

        .footer h4 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .footer p {
            line-height: 1.8;
        }

        .footer a {
            transition: 0.3s;
        }

        /* PROFIL DROPDOWN HOVER */
@media (min-width: 992px) {
    .navbar-custom .dropdown:hover > .dropdown-menu {
        display: block;
        margin-top: 0;
    }
}

        .footer a:hover {
            color: #ffc107 !important;
            padding-left: 5px;
        }

        .footer-bottom {
            font-size: 14px;
            opacity: 0.9;
        }

    </style>

</head>

<body>


{{-- NAVBAR --}}

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow sticky-top">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center fw-bold"
           href="{{ route('home') }}">

            @if(isset($profil) && $profil && $profil->logo)

                <img src="{{ asset('uploads/logo/'.$profil->logo) }}"
                     width="45"
                     height="45"
                     class="rounded-circle me-2 bg-white p-1">

            @else

                <div class="rounded-circle bg-white text-success
                            d-flex align-items-center justify-content-center me-2"
                     style="width:45px;height:45px;">
                    🏫
                </div>

            @endif

            <div>

                <div>
                    TK Islam Arrasyid
                </div>

                <small>
                    Website Resmi
                </small>

            </div>

        </a>


        {{-- TOMBOL MOBILE --}}

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>


        {{-- MENU --}}

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                
<li class="nav-item dropdown">

    <a class="nav-link dropdown-toggle"
       href="#"
       role="button"
       data-bs-toggle="dropdown"
       aria-expanded="false">
        Profil
    </a>

    <ul class="dropdown-menu">

        <li>
            <a class="dropdown-item" href="{{ route('sejarah') }}">
                Sejarah Sekolah
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="{{ route('visi-misi') }}">
                Visi & Misi
            </a>
        </li>


        <a class="dropdown-item" href="{{ route('struktur') }}">
    Struktur Organisasi
</a>

    </ul>

</li>


                <li class="nav-item">
                   <a class="nav-link" href="{{ route('halaman.guru') }}">
                        Guru
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('halaman.galeri') }}">
    Galeri
</a>
                       
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('halaman.kontak') }}">
    Kontak
</a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">

                    <a href="{{ route('login') }}"
                       class="btn btn-warning login-btn">

                        🔐 Login Admin

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>


{{-- CONTENT --}}

<main>

    @yield('content')

</main>


{{-- FOOTER --}}

<footer class="footer py-5">

    <div class="container">

        <div class="row">

            {{-- TENTANG --}}

            <div class="col-md-4 mb-4">

                <h4>
                    TK Islam Arrasyid
                </h4>

                <p>

                    Membentuk Generasi Islami,
                    Cerdas, Kreatif, dan Berakhlak Mulia.

                </p>

            </div>


            {{-- KONTAK --}}

            <div class="col-md-4 mb-4">

                <h4>
                    Kontak
                </h4>

                @if(isset($kontak) && $kontak)

                    <p>
                        📍 {{ $kontak->alamat }}
                    </p>

                    <p>
                        📞 {{ $kontak->telepon }}
                    </p>

                    <p>
                        📧 {{ $kontak->email }}
                    </p>

                @endif

            </div>


            {{-- MENU --}}

            <div class="col-md-4 mb-4">

                <h4>
                    Menu
                </h4>

                <p>
                    <a href="{{ route('home') }}#profil"
                       class="text-white text-decoration-none">
                        Profil
                    </a>
                </p>

                <p>
                    <a href="{{ route('home') }}#guru"
                       class="text-white text-decoration-none">
                        Guru
                    </a>
                </p>

                <p>
                    <a href="{{ route('home') }}#galeri"
                       class="text-white text-decoration-none">
                        Galeri
                    </a>
                </p>

                <p>
                    <a href="{{ route('home') }}#kontak"
                       class="text-white text-decoration-none">
                        Kontak
                    </a>
                </p>

            </div>

        </div>


        <hr class="border-light">


        <div class="text-center footer-bottom">

            © {{ date('Y') }} TK Islam Arrasyid.
            All Rights Reserved.

        </div>

    </div>

</footer>


{{-- BOOTSTRAP JS --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
