@extends('layouts.app')

@section('conteudo')
    <h1>{{ $area->nome }}</h1>

    @foreach($cursos as $curso)
        <x-cartao-curso :curso="$curso" />
    @endforeach 

@endsection