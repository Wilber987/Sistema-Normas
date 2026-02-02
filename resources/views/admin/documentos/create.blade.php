<form method="POST" enctype="multipart/form-data">
@csrf

<input name="nombre" placeholder="ISO 1057">
<input name="precio" placeholder="120">
<input type="file" name="archivo">

<button>Subir</button>
</form>
