<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'usuarios' => User::count(),
            'ventas' => Compra::where('estado','aprobado')->count(),
            'pendientes' => Compra::where('estado','pendiente')->count(),
            'accesos' => Visualizacion::count()
        ]);
    }

    public function crearDocumento()
    {
        return view('admin.documentos.create');
    }

    public function guardarDocumento(Request $r)
    {
        $pdf = $r->file('archivo')->store('documentos','public');

        Documento::create([
            'nombre'=>$r->nombre,
            'precio'=>$r->precio,
            'archivo_pdf'=>$pdf
        ]);
    }

    public function pagos()
    {
        $pagos = Compra::where('estado','pendiente')->get();
        return view('admin.pagos', compact('pagos'));
    }

    public function aprobarPago($id)
    {
        $p = Compra::find($id);
        $p->estado='aprobado';
        $p->save();
    }

    public function usuarios()
    {
        $users = User::where('role','user')->get();
        return view('admin.usuarios', compact('users'));
    }
}
