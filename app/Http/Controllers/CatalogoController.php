<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documento;
use App\Models\Categoria;

class CatalogoController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::all();
        $query = Documento::with('categoria');

        // BUSCAR
        if ($request->buscar) {
            $query->where('titulo', 'like', "%{$request->buscar}%");
        }

        // FILTRO CATEGORIA
        if ($request->categoria) {
            $query->where('categoria_id', $request->categoria);
        }

        // PAGINACIÓN
        $documentos = $query->paginate(8);

        // VER SI EL USUARIO COMPRÓ
        foreach ($documentos as $doc) {
            $doc->comprado = auth()->user()
                ->documentos()
                ->where('documento_id', $doc->id)
                ->exists();
        }

        return view('dashboard.catalogo', compact('documentos', 'categorias'));
    }
}
