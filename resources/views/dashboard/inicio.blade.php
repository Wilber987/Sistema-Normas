@extends('layouts.dashboard')

@section('title', 'Inicio')

@section('content')
<div class="max-w-6xl mx-auto">

@if(auth()->user()->role !== 'admin')

    <div class="bg-white shadow rounded p-8 text-center">
        <h1 class="text-3xl font-bold mb-4">
            👋 Bienvenido, {{ auth()->user()->name }}
        </h1>

        <p class="text-gray-600 text-lg">
            Gracias por usar la plataforma.
            Desde aquí podrás acceder a tus documentos y compras.
        </p>
    </div>

@else

    <h1 class="text-2xl font-bold mb-6">👤 Usuarios Registrados</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white shadow rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Rol</th>
                    <th class="p-3 text-left">Estado</th>
                    <th class="p-3 text-left">Acción</th>
                </tr>
            </thead>

            <tbody>
            @forelse($usuarios as $usuario)
            <tr class="border-t">
                <td class="p-3">{{ $usuario->id }}</td>
                <td class="p-3">{{ $usuario->name }}</td>
                <td class="p-3">{{ $usuario->email }}</td>

                <td class="p-3">
                    @if($usuario->role === 'admin')
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">
                            ADMIN
                        </span>
                    @else
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                            Usuario
                        </span>
                    @endif
                </td>

                {{-- ESTADO: SI EXISTE = ACTIVO --}}
                <td class="p-3">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
                        Activo
                    </span>
                </td>

                {{-- ACCIÓN --}}
                <td class="p-3">
                    @if($usuario->role !== 'admin')
                        <form method="POST"
      action="{{ route('admin.usuarios.baja', $usuario->id) }}"
      onsubmit="return confirm('⚠️ ¿Eliminar este usuario definitivamente?')">
    @csrf

    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
        Dar de baja
    </button>
</form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-4 text-center text-gray-500">
                    No hay usuarios registrados
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

@endif

</div>
@endsection
