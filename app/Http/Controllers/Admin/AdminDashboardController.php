<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Documento;
use App\Models\Compra;
use App\Models\Visualizacion;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'usuariosActivos' => User::count(),
            'documentosVendidos' => Compra::where('estado', 'aprobado')->count(),
            'pagosPendientes' => Compra::where('estado', 'pendiente')->count(),
            'visualizaciones' => Visualizacion::count(),
        ]);
    }
}
