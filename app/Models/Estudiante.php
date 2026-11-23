<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    /**
     * Atributos asignables (Mass Assignment).
     */
    protected $fillable = [
        'matricula',
        'carrera',
    ];

    /**
     * Atributos ocultos en serialización (JSON/API).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversión de tipos automática.
     */
    protected $casts = [
        'fecha_publicacion' => 'datetime',
        'es_activo' => 'boolean',
        'precio' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
