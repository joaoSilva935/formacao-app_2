@extends('layouts.app')

@section('nome', data_get($curso, 'nome'))

@section('conteudo')
    <p><a href="{{ route('cursos.index') }}" role="button" class="botao">Voltar aos cursos</a></p>

    <h1>{{ data_get($curso, 'nome') }}</h1>

    @if (data_get($curso, 'inscritos') >= data_get($curso, 'vagas'))
        <x-alerta tipo="aviso">Este curso está esgotado</x-alerta>
    @endif

    <p><strong>Área:</strong> {{ $curso->area?->nome ?? 'Sem área'}}</p>
    <p><strong>Descrição:</strong> {{ $curso->descricao }}</p>
    <p><strong>Duração:</strong> {{ $curso->duracao }}</p>
    <p><strong>Nível:</strong> {{ $curso->nivel }}</p>
    <p><strong>Inscritos:</strong> {{ $curso->inscritos }}</p>
@endsection
