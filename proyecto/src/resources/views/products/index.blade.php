@extends('landing.layouts.repaso')
@section('title', 'Productos')
@section('content')
<h1>Productos</h1>
    @if ($productos->isEmpty())
<p>No hay productos.</p>
    @else
<ul>
        @foreach ($productos as $p)
<li>
                {{ $loop->iteration }}. {{ $p->name }} - {{ $p->price }} €
                @if ($p->stock == 0) (agotado) @endif
</li>
        @endforeach
</ul>
    @endif
<a href="{{ route('products.create') }}">Crear productos de prueba</a>
@endsection