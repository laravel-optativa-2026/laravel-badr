# Tema 03: Layouts, Partials y Componentes Blade

| | |
|---|---|
| **Fecha de inicio** | 01/12/2026 |
| **Fecha de fin** | 10/12/2026 |
| **Tiempo dedicado** | 5 horas |
| **Rama de Git** | `tema02` |

---

## 1. 🎯 Objetivo del tema

Aprender a utilizar layouts, partials y componentes Blade para reutilizar código y organizar mejor las vistas de Laravel

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Creación del layout principal

Se crea un layout común para todas las páginas de la aplicación. De esta forma evitamos repetir código en cada vista.

Vista *layouts/landing.blade.php*
```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Agencia de Viajes')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main>
        @yield('content')
    </main>
    <footer>
        @include('_partials.footer')
    </footer>
</body>
</html>
```

### 2.2 Creación de partials

Se crean dos partials para reutilizar el menú de navegación y el pie de página.

Vista *_partials/navbar.blade.php*

```php
<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('services') }}">Services</a>
    <a href="{{ route('contact') }}">Contact</a>
</nav>
```

Vista *_partials/footer.blade.php*

```php
<footer>
    <p>&copy; 2026 Agencia de Viajes</p>
</footer>
```

---
### 2.3 Creación del componente Card

Se crea un componente anónimo para mostrar los destinos turísticos.

Vista *components/card.blade.php*

```php
@props(['title', 'image', 'price', 'days', 'description', 'link'])

<div class="card">

    <h2>{{ $title }}</h2>

    <img src="{{ asset('assets/images/' . $image) }}"
         alt="{{ $title }}"
         width="200">

    <p>Precio: {{ $price }} €</p>

    <p>Duración: {{ $days }} días</p>

    <p>{{ $description }}</p>

    <a href="{{ $link }}" target="_blank">
        Ver ciudad
    </a>

</div>
```

---

### 2.4 Creación de la página Home

Se crea una página principal para la empresa de viajes.

Vista *index.blade.php*

```php
@extends('landing.layouts.landing')

@section('title', 'Inicio')

@section('content')

    <h1>Agencia de Viajes</h1>
    <img src="{{ asset('assets/images/viajes.jpg') }}" alt="Paisaje de viaje" width="500">
    
@endsection
```

---

### 2.5 Creación de la página Contact

Se crea una página con información de contacto de la empresa.

Vista *contact.blade.php*

```php
@extends('layouts.app')

@section('title', 'Contact')

@section('content')

@extends('landing.layouts.landing')

@section('title','Contact')

@section('content')

<h1>Contacto</h1>

<img src="{{ asset('assets/images/mapa.png') }}"
     alt="Mapa"
     width="400">

<p>
    Teléfono:
    <a href="tel:600123123">600123123</a>
</p>

<p>
    Email:
    <a href="mailto:info@viajessol.com">
        info@viajessol.com
    </a>
</p>

<p>
    Dirección:
    Calle Principal 10, Alicante
</p>

@endsection

```
### 2.6 Creación de la página Services

Se crea una página de servicios utilizando el componente Blade creado anteriormente.

Vista *services.blade.php*

```php
@extends('landing.layouts.landing')

@section('title', 'Servicios')

@section('content')

<h1>Destinos disponibles</h1>

<div class="cards">

    <x-card
        title="París"
        image="paris.jpg"
        price="500"
        days="3"
        description="Visita la Torre Eiffel y disfruta de la gastronomía francesa."
        link="https://es.parisinfo.com"
    />

    <x-card
        title="París Premium"
        image="paris.jpg"
        price="750"
        days="5"
        description="Incluye hoteles de lujo y visitas guiadas por la ciudad."
        link="https://es.parisinfo.com"
    />

    <x-card
        title="París Express"
        image="paris.jpg"
        price="300"
        days="2"
        description="Viaje corto para conocer los lugares más importantes."
        link="https://es.parisinfo.com"
    />

</div>

@endsection

```

---
### 2.7 Definición de rutas

Se modifica el fichero *routes/web.php* para acceder a las tres páginas.

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

```
---
## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|----------|----------|
| `php artisan serve` | Inicia el servidor de desarrollo de Laravel. |
| `php artisan route:list` | Muestra todas las rutas disponibles. |

---
## 5. ✅ Resultado final

Vista *home.blade.php*

![Descripción de la captura](img/tema02/home.png)

Vista *services.blade.php*

![Descripción de la captura](img/tema02/services.png)

Vista *contact.blade.php*

![Descripción de la captura](img/tema02/contact.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** He aprendido a trabajar con layouts, partials y componentes Blade.
- **Qué me ha costado más:** Entender cómo reutilizar código mediante componentes.
