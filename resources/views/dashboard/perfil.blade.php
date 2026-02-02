@extends('layouts.dashboard')

@section('title', 'Perfil')

@section('content')
<h1 class="text-2xl font-bold mb-6">Mi Perfil</h1>

<div class="bg-white rounded shadow p-6 max-w-lg">
    <div class="mb-6">
        <h3 class="font-bold mb-4">Información Personal</h3>

        <div class="space-y-4">
            <div>
                <label class="block text-gray-600 mb-1">Nombre completo</label>
                <p class="border rounded p-3">
                    {{ auth()->user()->name }}
                </p>
            </div>

            <div>
                <label class="block text-gray-600 mb-1">Correo electrónico</label>
                <p class="border rounded p-3">
                    {{ auth()->user()->email }}
                </p>
            </div>

            <div>
                <label class="block text-gray-600 mb-1">Fecha de registro</label>
                <p class="border rounded p-3">
                    {{ auth()->user()->created_at->format('Y-m-d') }}
                </p>
            </div>
        </div>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        Editar perfil
    </button>
</div>
@endsection
