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