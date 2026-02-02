<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $table = 'documentos';

    protected $fillable = [
        'titulo',
        'descripcion',
        'precio',
        'archivo_pdf',
        'categoria_id',
        'visualizaciones',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }

    public function visualizaciones()
    {
        return $this->hasMany(Visualizacion::class);
    }

}
