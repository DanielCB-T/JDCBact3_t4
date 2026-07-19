<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Autor extends Model
{
    use HasFactory;
    protected $table = 'autores';
    protected $fillable = [
        'nombre',
        'nacionalidad',
    ];

    /**
     * Relación muchos a muchos: un Autor puede tener muchos Libros.
     */
    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class, 'autor_libro')
            ->withTimestamps();
    }
}
