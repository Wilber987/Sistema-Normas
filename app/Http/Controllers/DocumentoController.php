<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Visualizacion;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DocumentoController extends Controller
{
    public function catalogo(Request $request)
    {
        $query = Documento::with('categoria');

        // filtro categoria
        if ($request->categoria) {
            $query->where('categoria_id', $request->categoria);
        }

        // busqueda
        if ($request->buscar) {
            $query->where('nombre', 'like', "%{$request->buscar}%");
        }

        $documentos = $query->withExists([
            'compras as comprado' => function ($q) {
                $q->where('user_id', auth()->id())
                  ->where('estado', 'aprobado');
            }
        ])->get();

        $categorias = Categoria::all();

        return view('dashboard.catalogo', [
    'documentos' => $documentos,
    'categorias' => $categorias,
    'isAdmin' => auth()->user()->isAdmin(),
]);
    }

    public function ver($id)
    {
        $documento = Documento::findOrFail($id);

        // verificar compra aprobada
        $tieneAcceso = Compra::where('user_id', auth()->id())
            ->where('documento_id', $id)
            ->where('estado', 'aprobado')
            ->exists();

        if (!$tieneAcceso) {
            abort(403, 'No tienes acceso a este documento');
        }

        // 🔹 REGISTRAR VISUALIZACIÓN
        Visualizacion::create([
            'user_id'      => auth()->id(),
            'documento_id' => $documento->id,
            'fecha'        => now()
        ]);

        // 🔹 INCREMENTAR CONTADOR
        $documento->increment('visualizaciones');

        return view('dashboard.ver-documento', compact('documento'));
    }

    public function misDocumentos()
    {
        $documentos = Compra::where('user_id', auth()->id())
            ->where('estado', 'aprobado')
            ->with('documento')
            ->get();

        return view('dashboard.mis-documentos', compact('documentos'));
    }

    public function store(Request $request)
{
    // solo administrador  fijo
    if (!auth()->user()->isAdmin()) {
        abort(403);
    }

    $request->validate([
        'titulo' => 'required|string|max:255',
        'precio' => 'required|numeric',
        'categoria_id' => 'required|exists:categorias,id',
        'archivo' => 'required|mimes:pdf|max:20480',
    ]);

    // guardar archivo
    $rutaArchivo = $request->file('archivo')
        ->store('documentos', 'public');

    Documento::create([
        'titulo' => $request->titulo,
        'precio' => $request->precio,
        'categoria_id' => $request->categoria_id,
        'archivo_pdf' => $rutaArchivo,
        'visualizaciones' => 0,
    ]);

    return redirect()
        ->route('catalogo')
        ->with('success', 'Documento subido correctamente');
}

   public function inicio()
    {
        $user = Auth::user();

        // Si es admin (ajusta el campo según la Base de Datos)
        if ($user->role === 'admin') {
            $usuarios = User::all();
            return view('dashboard.inicio', compact('usuarios'));
        }

        // Usuario normal
        return view('dashboard.inicio');
    }


    public function darDeBajaUsuario($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta');
        }

        $usuario->delete();

        return back()->with('success', 'Usuario Dado de Bja orrectamente');
    }


}
