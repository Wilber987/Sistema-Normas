<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDocumentoController extends Controller
{
    public function index()
    {
        $documentos = Documento::with('categoria')->get();
        return view('admin.documentos.index', compact('documentos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.documentos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'categoria_id' => 'required',
            'archivo' => 'required|file|mimes:pdf',
        ]);

        $path = $request->file('archivo')->store('documentos');

        Documento::create([
            'nombre' => $request->nombre,
            'precio' => $request->precio,
            'categoria_id' => $request->categoria_id,
            'archivo' => $path,
            'visualizaciones' => 0,
        ]);

        return redirect()->route('admin.documentos')->with('success', 'Documento subido');
    }
}
