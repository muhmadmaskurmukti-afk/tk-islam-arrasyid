<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - TK Islam Arrasyid</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }


        /* ================= SIDEBAR ================= */

        .sidebar {

            position: fixed;

            top: 0;
            left: 0;

            width: 250px;
            height: 100vh;

            background: linear-gradient(
                180deg,
                #087f5b,
                #056b4c
            );

            color: white;

            z-index: 1000;

            box-shadow:
                3px 0 15px rgba(0,0,0,.12);

        }


        /* ================= LOGO ================= */

        .sidebar-header {

            height: 80px;

            display: flex;

            align-items: center;

            padding: 15px 20px;

            border-bottom:
                1px solid rgba(255,255,255,.15);

        }


        .sidebar-logo {

            width: 45px;
            height: 45px;

            object-fit: contain;

            background: white;

            padding: 4px;

            border-radius: 50%;

            margin-right: 10px;

        }


        .school-name {

            font-size: 16px;

            font-weight: bold;

            line-height: 20px;

        }


        .school-name small {

            font-size: 11px;

            opacity: .8;

            font-weight: normal;

        }


        /* ================= MENU ================= */

        .sidebar-menu {

            padding: 20px 12px;

        }


        .menu-title {

            font-size: 11px;

            text-transform: uppercase;

            opacity: .65;

            padding: 0 12px;

            margin-bottom: 10px;

            letter-spacing: 1px;

        }


        .sidebar-menu a {

            display: flex;

            align-items: center;

            gap: 12px;

            color: white;

            text-decoration: none;

            padding: 12px 14px;

            margin-bottom: 5px;

            border-radius: 10px;

            transition: .2s;

            font-size: 14px;

        }


        .sidebar-menu a:hover {

            background:
                rgba(255,255,255,.15);

            transform: translateX(3px);

        }


        .sidebar-menu a.active {

            background: white;

            color: #087f5b;

            font-weight: bold;

            box-shadow:
                0 4px 10px rgba(0,0,0,.10);

        }


        .sidebar-menu i {

            font-size: 18px;

            width: 22px;

            text-align: center;

        }


        /* ================= LOGOUT ================= */

        .logout-area {

            position: absolute;

            bottom: 20px;

            left: 12px;

            right: 12px;

        }


        .logout-btn {

            width: 100%;

            border: none;

            background:
                rgba(255,255,255,.12);

            color: white;

            padding: 11px;

            border-radius: 10px;

            transition: .2s;

        }


        .logout-btn:hover {

            background: #dc3545;

            color: white;

        }


        /* ================= MAIN ================= */

        .main-content {

            margin-left: 250px;

            min-height: 100vh;

        }


        /* ================= TOPBAR ================= */

        .topbar {

            height: 70px;

            background: white;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 30px;

            box-shadow:
                0 2px 10px rgba(0,0,0,.06);

        }


        .page-title {

            font-weight: bold;

            color: #087f5b;

            margin: 0;

        }


        .admin-user {

            display: flex;

            align-items: center;

            gap: 10px;

        }


        .admin-icon {

            width: 40px;

            height: 40px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #e9f7f1;

            color: #087f5b;

            border-radius: 50%;

            font-size: 20px;

        }


        .admin-name {

            font-size: 14px;

            font-weight: bold;

        }


        .admin-role {

            font-size: 11px;

            color: #888;

        }


        /* ================= CONTENT ================= */

        .content-wrapper {

            padding: 25px 30px;

        }


        /* ================= MOBILE ================= */

        @media(max-width: 768px) {

            .sidebar {

                width: 70px;

            }


            .sidebar-header {

                justify-content: center;

                padding: 10px;

            }


            .school-name,
            .menu-title,
            .sidebar-menu span,
            .logout-btn span {

                display: none;

            }


            .sidebar-logo {

                margin: 0;

            }


            .sidebar-menu a {

                justify-content: center;

                padding: 13px;

            }


            .sidebar-menu i {

                font-size: 20px;

            }


            .logout-btn {

                padding: 12px;

            }


            .main-content {

                margin-left: 70px;

            }


            .topbar {

                padding: 0 15px;

            }


            .content-wrapper {

                padding: 20px 15px;

            }

        }

    </style>

</head>


<body>


{{-- ================================================= --}}
{{-- SIDEBAR --}}
{{-- ================================================= --}}

<aside class="sidebar">


    {{-- HEADER SIDEBAR --}}

    <div class="sidebar-header">

        @php

            $profilSidebar = \App\Models\Profil::first();

        @endphp


        @if($profilSidebar && $profilSidebar->logo)

            <img
                src="{{ asset('uploads/logo/'.$profilSidebar->logo) }}"
                class="sidebar-logo"
                alt="Logo">

        @else

            <div
                class="sidebar-logo d-flex align-items-center justify-content-center">

                🏫

            </div>

        @endif


        <div class="school-name">

            TK Islam Arrasyid

            <small class="d-block">

                Panel Administrator

            </small>

        </div>

    </div>



    {{-- MENU --}}

    <div class="sidebar-menu">

        <div class="menu-title">

            Menu Utama

        </div>


        {{-- DASHBOARD --}}

        <a
            href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-speedometer2"></i>

            <span>
                Dashboard
            </span>

        </a>


        {{-- PROFIL --}}

        <a
            href="{{ route('profil.index') }}"
            class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">

            <i class="bi bi-building"></i>

            <span>
                Profil Sekolah
            </span>

        </a>


        {{-- GURU --}}

        <a
            href="{{ route('guru.index') }}"
            class="{{ request()->routeIs('guru.*') ? 'active' : '' }}">

            <i class="bi bi-people"></i>

            <span>
                Data Guru
            </span>

        </a>


        {{-- GALERI --}}

        <a
            href="{{ route('galeri.index') }}"
            class="{{ request()->routeIs('galeri.*') ? 'active' : '' }}">

            <i class="bi bi-images"></i>

            <span>
                Galeri
            </span>

        </a>


        {{-- BERITA --}}

        <a
            href="{{ route('berita.index') }}"
            class="{{ request()->routeIs('berita.*') ? 'active' : '' }}">

            <i class="bi bi-newspaper"></i>

            <span>
                Berita
            </span>

        </a>


        {{-- KONTAK --}}

        <a
            href="{{ route('kontak.index') }}"
            class="{{ request()->routeIs('kontak.*') ? 'active' : '' }}">

            <i class="bi bi-telephone"></i>

            <span>
                Kontak
            </span>

        </a>

    </div>



    {{-- LOGOUT --}}

    <div class="logout-area">

        <form
            action="{{ route('logout') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="logout-btn">

                <i class="bi bi-box-arrow-right"></i>

                <span>
                    Logout
                </span>

            </button>

        </form>

    </div>


</aside>



{{-- ================================================= --}}
{{-- MAIN CONTENT --}}
{{-- ================================================= --}}

<div class="main-content">


    {{-- TOPBAR --}}

    <div class="topbar">


        <div>

            <h5 class="page-title mb-0">

                Dashboard Admin

            </h5>

            <small class="text-muted">

                Panel Pengelolaan TK Islam Arrasyid

            </small>

        </div>



        <div class="d-flex align-items-center gap-3">


            {{-- LIHAT WEBSITE --}}

            <a
                href="{{ route('home') }}"
                target="_blank"
                class="btn btn-outline-success btn-sm rounded-pill px-3">

                <i class="bi bi-globe me-1"></i>

                Lihat Website

            </a>



            {{-- ADMIN --}}

            <div class="admin-user">

                <div class="admin-icon">

                    <i class="bi bi-person"></i>

                </div>


                <div>

                    <div class="admin-name">

                        {{ Auth::user()->name }}

                    </div>

                    <div class="admin-role">

                        Administrator

                    </div>

                </div>

            </div>


        </div>

    </div>



    {{-- ISI HALAMAN --}}

    <main class="content-wrapper">

        @yield('content')

    </main>


</div>



<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>