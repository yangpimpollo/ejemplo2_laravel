
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link rel="icon" type="png" href="{{ asset('img/ico.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Coral+Pixels&display=swap" rel="stylesheet">

    @vite('resources/css/global.css')

    <!-- Aquí se "inyectarán" los CSS de otras vistas -->
    @stack('styles')
    
</head>
<body>
    <header>
            <h1>welcome to chocobo blog !   . . .  🐦</h1>
    </header>
    <nav>
        <ul>
            <li><a href="laravel 13"><img src="{{ asset('img/ico.png') }}" alt="Icono" width="45"></a></li>
            <li><a href="/">Home</a></li>
            <li><a href="/about">About</a></li>
            <li><a href="/menu">Menu</a></li>
            <li><a href="/login">Login</a></li>
        </ul>
    </nav>
    <main>
        <div class="container">
            @yield('content')
        </div>

    </main>
    <footer>
        <p>&copy; 2026 My App. All rights reserved.</p>             
    </footer>
    

</body>
</html>