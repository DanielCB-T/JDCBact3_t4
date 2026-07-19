<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    /**
     * Relación uno a muchos: una Categoria tiene muchos Libros.
     */
    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class);
    }
}
