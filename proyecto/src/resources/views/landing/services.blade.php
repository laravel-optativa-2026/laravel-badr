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
