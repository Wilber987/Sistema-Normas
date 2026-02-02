@extends('layouts.dashboard')

@section('title', 'Historial de Pagos')

@section('content')
<div class="max-w-6xl mx-auto">

<h1 class="text-2xl font-bold mb-6">💰 Historial de Pagos</h1>

<div class="bg-white shadow rounded overflow-hidden">
<table class="w-full text-sm">
<thead class="bg-gray-100">
<tr>

@if(auth()->user()->role == 'admin')
<th class="p-3">Usuario</th>
@endif

<th class="p-3">Documento</th>
<th class="p-3">Precio</th>
<th class="p-3">Estado</th>

@if(auth()->user()->role == 'admin')
<th class="p-3">Acción</th>
@endif

</tr>
</thead>

<tbody>
@foreach($pagos as $pago)
<tr class="border-t">

{{-- ADMIN VE USUARIO --}}
@if(auth()->user()->role == 'admin')
<td class="p-3">{{ $pago->user->name }}</td>
@endif

<td class="p-3">{{ $pago->documento->titulo }}</td>

<td class="p-3">${{ number_format($pago->documento->precio,2) }}</td>

<td class="p-3">
@if($pago->estado == 'pendiente')
<span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Pendiente</span>
@elseif($pago->estado == 'aprobado')
<span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Aprobado</span>
@else
<span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Rechazado</span>
@endif
</td>

{{-- SOLO ADMIN VE BOTONES --}}
@if(auth()->user()->role == 'admin')
<td class="p-3 flex gap-2">

@if($pago->estado == 'pendiente')
<form method="POST" action="{{ route('admin.pagos.aprobar', $pago->id) }}">
@csrf
<button class="bg-green-600 text-white px-3 py-1 rounded text-xs">Aprobar</button>
</form>

<form method="POST" action="{{ route('admin.pagos.rechazar', $pago->id) }}">
@csrf
<button class="bg-red-600 text-white px-3 py-1 rounded text-xs">Rechazar</button>
</form>
@endif

</td>
@endif

</tr>
@endforeach
</tbody>
</table>
</div>

</div>
@endsection
