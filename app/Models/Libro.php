<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    /**
     * Atributos asignables (Mass Assignment).
     */
    protected $fillable = [
        'isbn',
        'titulo',
        'autor',
        'ejemplares',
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

    public static function comprobarIsbnLibre(int $isbn): bool
    {
        $existe = self::where('isbn', $isbn)->exists();
        return !$existe;
    }
}
