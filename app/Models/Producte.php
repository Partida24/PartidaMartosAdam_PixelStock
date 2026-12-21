<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producte extends Model
{
    protected $table = 'productes';  // Indica a Laravel la tabla que utiliza en mysql

    protected $fillable = [         // Campos a rellenar meidante Producte::create()
        'sku',
        'nom',
        'plataforma',
        'preu_venda',
        'categoria_id'
    ];

    protected function casts(): array       // Transforma los datos
    {
        return [
            'plataforma' => Plataforma::class,
            'preu_venda' => 'decimal:2',
        ];
    }

    public function categoria(): BelongsTo  // Relació amb 1:N Categoria //
    {
        return $this->belongsTo(Categoria::class);
    }
}
