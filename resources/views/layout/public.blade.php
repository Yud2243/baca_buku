<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <h1>Halaman Public</h1>
        <!-- Header Content -->
    </header>

    <nav>
        <!-- Navigation Content -->
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        Ini Bagian Footer
        <!-- Footer Content -->
    </footer>
</body>
</html>