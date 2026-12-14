@extends('layouts.app')

@section('nome', 'Início')

@push('estilos')
    <style>
        .etiqueta-informatica { color: red;}
        .etiqueta-multimedia { color: blue;}
        .etiqueta-marketing { color: green;}
        .etiqueta-gestao { color: purple;}
    </style>
@endpush

@section('conteudo')
    <h1>{{ config('app.name') }}</h1>
    <p>Bem-vindo à sua aplicação de formação!</p>
    <p>Nesta app, poderá explorar diveros cursos, recursos de aprendizagem e áreas de estudo para aprimorar suas habilidades.</p>
    <p><a href="{{ route('cursos.index') }}" class="botao">Ver Cursos</a></p>

    <h2>Cursos por área</h2>
    <ul>
        @foreach($areas as $area)
            <li>
                <span class="etiqueta-{{ $area->slug }}">{{ $area->nome }}</span>
                <span>({{ $area->cursos_count }} cursos)</span>
            </li>
        @endforeach
    </ul>

    <h2>Cursos Disponíveis</h2>
    @php
        $cursosDisponiveis = $cursos->filter(function ($curso) {
            return $curso->inscritos < $curso->vagas;
        });
    @endphp

    <div class="grelha">
        @forelse($cursosDisponiveis as $curso)
            <x-cartao-curso :curso="$curso" />
        @empty
            <x-alerta>Ainda não há cursos disponíveis.</x-alerta>
        @endforelse
    </div>
@endsection
