<x-layouts::auth>
<div class="p-8">

<div class="text-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Crear Cuenta</h2>
    <p class="text-sm text-gray-500">Accede a normas ISO y estándares internacionales</p>
</div>

<form method="POST" action="{{ route('register.store') }}" class="space-y-3">
@csrf

<input type="text" name="name" required
class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 text-gray-900"
placeholder="Nombre completo">

<input type="email" name="email" required
class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 text-gray-900"
placeholder="Correo electrónico">

<input type="password" name="password" required
class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 text-gray-900"
placeholder="Contraseña">

<input type="password" name="password_confirmation" required
class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-500 text-gray-900"
placeholder="Confirmar contraseña">

<button type="submit"
class="w-full bg-sky-600 hover:bg-sky-700 text-white py-2 rounded-lg font-semibold shadow">
Crear cuenta
</button>

</form>

<p class="text-center text-sm mt-4 text-gray-600">
¿Ya tienes cuenta?
<a href="{{ route('login') }}" class="text-sky-600 font-semibold">Iniciar sesión</a>
</p>

</div>
</x-layouts::auth>
