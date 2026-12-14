<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;

class AreaController extends Controller
{
    public function show(Area $area)
    {
        $cursos = $area->cursos()
            ->orderBy('duracao')
            ->get();
        
        return view('areas.show', compact('area', 'cursos'));
    }
}
