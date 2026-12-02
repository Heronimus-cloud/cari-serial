<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Cari Serial')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

    <style>
        body {
            background: #f6f8fa;
        }

        .poster {
            height: 300px;
            object-fit: cover;
        }

        .poster-empty {
            height: 300px;
            background: #e9ecef;
        }
    </style>
</head>

<body>

    <nav class="navbar bg-dark navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('serial.index') }}">
                Cari Serial
            </a>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="container pb-4 text-secondary small">
        Sumber data:
        <a href="https://www.tvmaze.com/">TVmaze</a>.
        Lisensi data
        <a href="https://creativecommons.org/licenses/by-sa/4.0/">
            CC BY-SA 4.0
        </a>.
        Data diolah untuk ditampilkan pada aplikasi latihan.
    </footer>

</body>

</html>