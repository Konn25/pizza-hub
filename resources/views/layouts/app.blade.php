<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PizzaHub')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                PizzaHub
            </a>

            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('categories.index') }}">
                    Categories
                </a>
            </div>
            <div class="navbar-nav">
                <a class="nav-link {{ request()->routeIs('ingredients.*') ? 'active' : '' }}"
                    href="{{ route('ingredients.index') }}">
                    Ingredients
                </a>
            </div>
            <div class="navbar-nav">
                <a class="nav-link {{ request()->routeIs('inventory-movements.*') ? 'active' : '' }}"
                    href="{{ route('inventory-movements.index') }}">
                    Movements
                </a>
            </div>

        </div>
    </nav>

    <main class="container py-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

            </div>
        @endif

        @yield('content')

    </main>

    <footer class="text-center text-muted py-4">
        &copy; {{ date('Y') }} PizzaHub
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
