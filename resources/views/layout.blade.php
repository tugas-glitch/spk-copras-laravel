<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPK COPRAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Icon (optional) --}}
    {{-- <link rel="icon" href="/favicon.ico"> --}}

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
        footer {
            font-size: 14px;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('input') }}">
            SPK COPRAS
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('about.copras') }}" class="btn btn-light btn-sm">
                Tentang COPRAS
            </a>
        </div>
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>

<footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>
        © {{ date('Y') }} SPK COPRAS — Sistem Pendukung Keputusan
    </small>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
