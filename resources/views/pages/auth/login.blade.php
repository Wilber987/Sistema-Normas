<x-layouts::auth>
<div class="p-8">

<div class="text-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Iniciar sesión</h2>
    <p class="text-sm text-gray-500">Accede a normas ISO y estándares internacionales</p>
</div>

<form method="POST" action="{{ route('login.store') }}" class="space-y-4">
@csrf

{{-- EMAIL --}}
<div>
<input type="email" name="email" required
class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-gray-900"
placeholder="Correo electrónico">
</div>

{{-- PASSWORD --}}
<div>
<input type="password" name="password" required
class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-gray-900"
placeholder="Contraseña">
</div>

{{-- BOTON --}}
<button type="submit"
class="w-full bg-sky-600 hover:bg-sky-700 text-white py-2 rounded-lg font-semibold shadow">
Iniciar sesión
</button>

</form>

<p class="text-center text-sm mt-4 text-gray-600">
¿No tienes cuenta?
<a href="{{ route('register') }}" class="text-sky-600 font-semibold">Crear cuenta</a>
</p>

</div>
</x-layouts::auth>
