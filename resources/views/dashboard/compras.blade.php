@extends('layouts.dashboard')

@section('title', 'Comprar Documento')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Compra de Documento</h1>

    <div class="bg-white p-6 rounded shadow border">
        <h2 class="text-xl font-bold mb-2">{{ $documento->nombre }}</h2>
        <p class="text-gray-600 mb-4">{{ $documento->descripcion }}</p>
        <p class="text-2xl font-bold text-blue-600 mb-6">${{ number_format($documento->precio,2) }}</p>

        <!-- QR -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/qr-pago.png') }}" class="w-48 mx-auto mb-2">
            <p class="text-gray-600">Escanee el QR y suba el comprobante</p>
        </div>

        <!-- Formulario -->
        <form action="{{ route('enviar-pago', $documento->id) }}" method="POST" enctype="multipart/form-data"
      class="space-y-4">
    @csrf

    <div>
        <label class="block mb-2 font-medium">Subir comprobante</label>
        <input type="file" name="comprobante" required
               class="border rounded p-2 w-full">
    </div>

    <button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded w-full font-semibold">
        Enviar pago
    </button>
</form>

        @if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Pago enviado',
    text: 'Tu comprobante fue enviado correctamente',
    confirmButtonColor: '#2563eb'
});
</script>
@endif


        @if(session('success'))
        <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded">
            <p class="text-green-800 font-medium">{{ session('success') }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
