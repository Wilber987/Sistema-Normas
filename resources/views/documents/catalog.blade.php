@extends('layouts.app.sidebar')

@section('content')
<h2 class="text-2xl font-bold mb-6">Catálogo de Documentos</h2>

<!-- FILTROS -->
<form class="flex gap-4 mb-6">
    <input
        type="text"
        name="buscar"
        placeholder="Buscar documento..."
        class="border rounded-lg px-4 py-2 w-1/3">

    <select name="categoria" class="border rounded-lg px-4 py-2">
        <option value="">Todas las categorías</option>
        <option value="ISO">ISO</option>
        <option value="Calidad">Calidad</option>
    </select>

    <button class="bg-purple-600 text-white px-6 rounded-lg">
        Filtrar
    </button>
</form>

<!-- TARJETAS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
@foreach($documents as $doc)
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold text-lg">{{ $doc->nombre }}</h3>
        <p class="text-gray-500">{{ $doc->categoria }}</p>
        <p class="text-purple-600 font-semibold mt-2">
            Bs {{ $doc->precio }}
        </p>

        @if(in_array($doc->id, $purchased))
            <a href="#"
               class="block mt-4 text-center bg-green-600 text-white py-2 rounded-lg">
                Ver documento
            </a>
        @else
            <a href="#"
               class="block mt-4 text-center bg-purple-600 text-white py-2 rounded-lg">
                Comprar acceso
            </a>
        @endif
    </div>
@endforeach
</div>
@endsection
