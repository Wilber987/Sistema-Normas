<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Compra;
use Illuminate\Http\Request;

class CompraController extends Controller
{
    public function comprar($id)
    {
        $documento = Documento::findOrFail($id);
        return view('dashboard.compras', compact('documento'));
    }

    public function enviarPago(Request $request, $id)
    {
        $request->validate([
            'comprobante' => 'required|image|max:2048'
        ]);

        $ruta = $request->file('comprobante')->store('comprobantes', 'public');

        Compra::create([
            'user_id' => auth()->id(),
            'documento_id' => $id,
            'comprobante' => $ruta,
            'estado' => 'pendiente',
            'fecha_compra' => now()
        ]);

        return redirect()->route('dashboard.mis-documentos')
            ->with('success', 'Pago enviado, en verificación.');
    }

    public function historial()
    {
        // ADMIN VE TODOS LOS PAGOS
        if (auth()->user()->role == 'admin') {

            $pagos = Compra::with(['user', 'documento'])
                ->orderBy('created_at', 'desc')
                ->get();

        }
        // USUARIO VE SOLO SUS PAGOS
        else {

            $pagos = Compra::with('documento')
                ->where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('dashboard.historial-pagos', compact('pagos'));
    }

    public function aprobar($id)
    {
        if(auth()->user()->role != 'admin'){
            abort(403);
        }

        $compra = Compra::findOrFail($id);
        $compra->estado = 'aprobado';
        $compra->save();

        return back()->with('success', 'Pago aprobado');
    }

    public function rechazar($id)
    {
        if(auth()->user()->role != 'admin'){
            abort(403);
        }

        $compra = Compra::findOrFail($id);
        $compra->estado = 'rechazado';
        $compra->save();

        return back()->with('success', 'Pago rechazado');
    }


}
