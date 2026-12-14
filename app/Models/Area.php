<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'slug'])]
class Area extends Model
{
    public function cursos(): HasMany 
    {
        return $this->hasMany(Curso::class);
    }
}
