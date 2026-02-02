@extends('layouts.dashboard')

@section('title', 'Catálogo')

@section('content')
<h1 class="text-2xl font-bold mb-6">Catálogo de Documentos</h1>
@if(session('success'))
<div class="mb-4 bg-green-100 text-green-800 p-3 rounded">
    {{ session('success') }}
</div>
@endif
@if($isAdmin)
<div class="mb-6 bg-blue-50 p-4 rounded border border-blue-300">
    <h2 class="font-bold mb-2">Panel Administrador</h2>

    <form action="{{ route('admin.documentos.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @csrf
        <input type="text" name="titulo" placeholder="Titulo del Documento" class="border p-2 rounded">
        <input type="number" name="precio" placeholder="Precio" class="border p-2 rounded">
        <select name="categoria_id" class="border p-2 rounded">
            @foreach($categorias as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
            @endforeach
        </select>
        <input type="file" name="archivo" class="border p-2 rounded">
        <button class="bg-blue-600 text-white rounded px-4 py-2">
            Subir Documento
        </button>
    </form>
</div>
@endif
<!-- Filtros -->
<div class="flex gap-4 mb-6">
    <form method="GET" class="flex gap-4 w-full">
        <select name="categoria" class="border rounded p-2">
            <option value="">Todas las categorías</option>
            @foreach($categorias ?? [] as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
            @endforeach
        </select>

        <input type="text" name="buscar" placeholder="Buscar..."
               class="border rounded p-2 flex-1">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Filtrar
        </button>
    </form>
</div>

<!-- Documentos -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

@forelse($documentos as $doc)
<div class="bg-white p-4 rounded shadow border">
    <h3 class="font-bold text-lg">{{ $doc->titulo }}</h3>
    <p class="text-gray-600 text-sm">{{ $doc->categoria->nombre ?? 'Sin categoría' }}</p>
    <p class="text-lg font-bold my-2">${{ $doc->precio }}</p>

    <div class="flex justify-between items-center mt-3">

        @if($doc->comprado)
            <span class="text-green-600 font-semibold">✅ Comprado</span>

            <a href="{{ route('dashboard.documento', $doc->id) }}"
               class="bg-green-600 text-white px-4 py-2 rounded">
               Ver documento
            </a>
        @else
            <span class="text-red-600 font-semibold">🔒 No comprado</span>

            <a href="{{ route('dashboard.compras', $doc->id) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
               Comprar acceso
            </a>
        @endif

    </div>
</div>
@empty
<p>No hay documentos</p>
@endforelse

</div>
@endsection
