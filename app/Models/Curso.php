<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nome', 'area_id', 'descricao', 'duracao', 'nivel', 'vagas', 'inscritos'])]
class Curso extends Model
{
    protected function casts(): array 
    {
        return ['data' => 'date'];
    }
    public function area(): BelongsTo 
    {
        return $this->belongsTo(Area::class);
    }
}
