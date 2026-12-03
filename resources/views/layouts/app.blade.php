
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Courier Performance')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-container">

        <aside class="sidebar">
            <div class="brand">
     <img
        src="{{ asset('images/bos.png') }}"
        alt="bosOnline Logo"
        class="brand-logo"
        >
        </div>

            <nav class="sidebar-menu">
                <a href="{{ url('/') }}"
                   class="menu-link active">
                    <span>☆</span>
                    Courier Rating
                </a>
            </nav>
        </aside>

        <main class="main-content">
            @yield('content')
        </main>

    </div>
</body>
</html>
