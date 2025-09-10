<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Empresarial- Desenvolvimento Web II - @yield('title', 'Página Inicial')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.navbar')
    
    <main class="container mt-4">
        @yield('content')
    </main>
    
    @include('partials.footer')
</body>
</html>