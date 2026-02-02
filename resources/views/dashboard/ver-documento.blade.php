@extends('layouts.dashboard')
@section('title', 'Visualizador de Documento')

@section('content')
<div class="max-w-6xl mx-auto">

<div class="bg-white rounded shadow p-6 mb-4">
    <h1 class="text-2xl font-bold">{{ $documento->nombre }}</h1>
    <p class="text-gray-600">{{ $documento->descripcion }}</p>
    <p class="mt-2 font-bold text-blue-600">${{ number_format($documento->precio,2) }}</p>
</div>

@if($documento->archivo_pdf)
<div class="bg-white shadow rounded p-4">
    <iframe src="{{ asset('storage/'.$documento->archivo_pdf) }}"
            class="w-full h-screen border"></iframe>
</div>
@else
<div class="bg-yellow-50 p-4 border border-yellow-200 rounded">
    <p class="text-yellow-800">Este documento no tiene PDF cargado.</p>
</div>
@endif

</div>
@endsection
