<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>@yield('title')</title></head>
<body>
    <nav><a href="{{ route('products.index') }}">Productos</a></nav>
    <main>@yield('content')</main>
</body>
</html>