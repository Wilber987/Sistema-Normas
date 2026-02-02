<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visualizacion extends Model
{
    protected $table = 'visualizaciones'; // IMPORTANTE
    public $timestamps = false;
    protected $fillable = ['user_id', 'documento_id', 'fecha'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }
}
