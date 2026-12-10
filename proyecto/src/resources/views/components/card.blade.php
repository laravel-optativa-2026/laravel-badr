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