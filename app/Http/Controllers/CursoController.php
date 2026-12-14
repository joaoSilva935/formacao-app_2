<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
// use Illuminate\Support\Facades\DB;
use App\Models\Curso;
use App\Models\Area;

class CursoController extends Controller
{
    public function index(Request $request): View 
    {
        $area = $request->query('area');
        $disponibilidade = $request->query('disponibilidade');

        $cursos = Curso::query()
            ->when($area, fn($consulta) => $consulta->whereRelation('area', 'slug', $area))
            ->when($disponibilidade === 'Lotados',
                fn($consulta) => $consulta->whereColumn('inscritos', '>=', 'vagas'))
            ->when($disponibilidade === 'Disponíveis',
                fn($consulta) => $consulta->whereColumn('inscritos', '<', 'vagas'))
            ->orderBy('duracao')
            ->get();

        // if ($area) {
        //     $cursos = array_filter($cursos,
        //         fn ($curso) => $curso['area'] === $area);
        // }

        return view('cursos.index', [
            'cursos' => $cursos,
            'area' => $area,
            'disponibilidade' => $disponibilidade,
            'areas' => Area::orderBy('nome')->get(),
        ]);
    }
    
    public function show(int $id): View
    {
        // $curso = $this->procurar($id);
        $curso = Curso::query()
            ->where('id', $id)
            ->firstOrFail();

        if ($curso === null) {
            abort(404);
        }

        return view('cursos.show', ['curso' => $curso]);
    }

    // private function procurar(int $id): ?array 
    // {
    //     foreach (config('cursos') as $curso) {
    //         if ($curso['id'] === $id) {
    //             return $curso;
    //         }
    //     }

    //     return null;
    // }
}
