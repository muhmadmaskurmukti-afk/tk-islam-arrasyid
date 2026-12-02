
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Admin - TK Islam Arrasyid</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen bg-green-50 flex items-center justify-center p-4 sm:p-8">

        <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <!-- FOTO SEKOLAH -->
            <div class="relative min-h-[260px] md:min-h-[620px]">

                <img
                    src="{{ asset('images/banner-login.jpg') }}"
                    alt="Foto kegiatan TK Islam Arrasyid"
                    class="absolute inset-0 w-full h-full object-cover"
                >

                <div class="absolute inset-0 bg-gradient-to-t from-green-900/70 via-transparent to-transparent"></div>

                <div class="absolute bottom-8 left-7 right-7 text-white">
                    <h2 class="text-2xl sm:text-3xl font-bold">
                        TK Islam Arrasyid
                    </h2>

                    <p class="mt-2 text-sm sm:text-base">
                        Membentuk generasi islami, cerdas, kreatif,
                        dan berakhlak mulia.
                    </p>
                </div>

            </div>

            <!-- FORM LOGIN -->
            <div class="flex items-center justify-center p-7 sm:p-12 md:p-14 bg-green-100">

                <div class="w-full max-w-md">

                    <div class="text-center mb-8">


                        <h1 class="text-2xl sm:text-3xl font-bold text-green-800">
                            LOGIN ADMIN
                        </h1>

                        <p class="text-gray-500 mt-2 text-sm">
                            Website Resmi TK Islam Arrasyid
                        </p>

                        <p class="text-gray-400 text-xs mt-1">
                            Silakan masuk untuk mengelola website sekolah
                        </p>

                    </div>

                    {{ $slot }}

                    <div class="text-center mt-7">
                        <a href="/"
                           class="text-sm font-medium text-green-700 hover:text-green-900">
                            ← Kembali ke Halaman Utama
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
