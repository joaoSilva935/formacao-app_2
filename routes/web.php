<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\AreaController;

use App\Models\Area;
use App\Models\Curso;

$cursos = config('cursos');

Route::get('/', function () {

    $areas = Area::withCount('cursos')->get();

    $cursos = Curso::with('area')->get();

    return view('inicio', [
        'areas' => $areas,
        'cursos' => $cursos,
    ]);
})->name('inicio');

Route::get('/cursos', [CursoController::class, 'index'])
    ->name('cursos.index'); 
// {
//     $area = request('area');
//     $disponibilidade = request('disponibilidade');

//     if ($area) {
//         $cursos = array_filter($cursos, 
//            fn ($curso) => $curso['area'] === $area
//         );
//     }
    
//     if($disponibilidade === 'Lotados') {
//         $cursos = array_filter($cursos,
//            fn ($curso) => $curso['inscritos'] >= $curso['vagas']
//         );
//     } elseif ($disponibilidade === 'Disponíveis') {
//         $cursos = array_filter(
//             $cursos,
//             fn ($curso) => $curso['inscritos'] <= $curso['vagas']
//         );
//     }

//     return view('cursos.index', [
//         'cursos' => $cursos,
//         'area' => $area,
//         'disponibilidade' => $disponibilidade
//     ]);

// };

Route::get('/cursos/{id}', [CursoController::class, 'show'])
    ->whereNumber('id')
    ->name('cursos.show');
//  {
//     $curso = null;

//     foreach ($cursos as $item) {
//         if ($item['id'] === $id) {
//             $curso = $item;
//         }
//     }

//     if ($curso === null) {
//         abort(404);
//     }

//     return view('cursos.show', ['curso' => $curso]);
// })->whereNumber('id');
Route::get('/areas/{area:slug}', [AreaController::class, 'show'])
    ->name('areas.show');

Route::fallback(function() {
    return response()->view('errors.404', [], 404);
});