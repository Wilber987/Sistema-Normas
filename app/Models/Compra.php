<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Documento;

class Compra extends Model
{
    protected $fillable = [
        'user_id',
        'documento_id',
        'estado',
        'comprobante',
        'fecha_compra',
        'fecha_vencimiento',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }
}
