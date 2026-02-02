@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Panel de Administración</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">Usuarios activos</p>
        <p class="text-3xl font-bold">{{ $usuariosActivos }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">Documentos vendidos</p>
        <p class="text-3xl font-bold">{{ $documentosVendidos }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">Pagos pendientes</p>
        <p class="text-3xl font-bold">{{ $pagosPendientes }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-gray-500">Visualizaciones</p>
        <p class="text-3xl font-bold">{{ $visualizaciones }}</p>
    </div>

</div>
@endsection
