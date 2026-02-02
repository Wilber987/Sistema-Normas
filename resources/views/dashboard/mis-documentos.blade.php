@extends('layouts.dashboard')

@section('title', 'Mis Documentos')

@section('content')
<div class="max-w-6xl mx-auto">
<h1 class="text-2xl font-bold mb-6">Mis Documentos</h1>

<div class="bg-white rounded shadow border overflow-hidden">
<table class="min-w-full text-sm">
<thead class="bg-zinc-100 text-zinc-700">
<tr>
    <th class="px-6 py-3 text-left font-semibold">Documento</th>
    <th class="px-6 py-3 text-left font-semibold">Fecha de compra</th>
    <th class="px-6 py-3 text-left font-semibold">Estado</th>
    <th class="px-6 py-3 text-left font-semibold">Acciones</th>
</tr>
</thead>

<tbody class="divide-y">

@forelse($documentos as $doc)
<tr>
    <td class="px-6 py-4 font-medium">{{ $doc->documento->nombre }}</td>
    <td class="px-6 py-4 text-zinc-600">{{ $doc->fecha_compra }}</td>

    <td class="px-6 py-4">
        @if($doc->fecha_vencimiento && $doc->fecha_vencimiento < now())
            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Vencido</span>
        @else
            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Activo</span>
        @endif
    </td>

    <td class="px-6 py-4 flex gap-2">
        <a href="{{ route('dashboard.documento', $doc->documento->id) }}"
           class="bg-blue-600 text-white px-3 py-2 rounded text-xs hover:bg-blue-700">Ver</a>

        @if($doc->documento->archivo_pdf)
        <a href="{{ asset('storage/'.$doc->documento->archivo_pdf) }}"
           class="bg-zinc-700 text-white px-3 py-2 rounded text-xs hover:bg-zinc-800">Descargar</a>
        @endif
    </td>
</tr>
@empty
<tr>
<td colspan="4" class="px-6 py-4 text-center text-gray-500">
No has comprado documentos aún.
</td>
</tr>
@endforelse

</tbody>
</table>
</div>
</div>
@endsection
