@extends('layouts.app')

@section('nome', 'Cursos')

@push('estilos')
    <style>
        .grid {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
    </style>
@endpush

@section('conteudo')
    <p><a href="/" class="botao">Voltar à página inicial</a></p>
    <h1>Cursos @if ($area) - {{ ucfirst($area) }} @endif</h1>

    <hr>
        <div class="grid">
            <div>
                <p>
                    <a href="{{ route('cursos.index') }}">
                        Todos os cursos
                    </a>
                </p>
            </div>

            <div>
                <p>
                    <a href="{{ route('cursos.index', ['disponibilidade' => 'Disponíveis']) }}">
                        Disponíveis
                    </a>
                </p>
            </div>

            <div>
                <p>
                    <a href="{{ route('cursos.index', ['disponibilidade' => 'Lotados']) }}">
                        Lotados
                    </a>
                </p>
            </div>

            @foreach($areas as $areaFiltro)
                <div>
                    <p>
                        <a href="{{ route('cursos.index', ['area' => $areaFiltro->slug]) }}">
                            {{ $areaFiltro->nome }}
                        </a>
                    </p>
                </div>
            @endforeach
        </div>
        @if(empty($cursos))
            <x-alerta tipo="aviso">Não há cursos para mostrar.</x-alerta>
        @else 
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Área</th>
                        <th>Duração</th>
                        <th>Vagas Disponíveis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cursos as $curso)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><a href="{{ route('cursos.show', data_get($curso, 'id')) }}">{{ data_get($curso, 'nome') }}</a></td>
                            <td>{{ data_get($curso, 'area') }}</td>
                            <td>{{ data_get($curso, 'duracao') }}</td>
                            <td>
                                @if(data_get($curso, 'inscritos') >= data_get($curso, 'vagas'))
                                    <strong>Curso Lotado</strong>
                                @else
                                    {{ data_get($curso, 'vagas') - data_get($curso, 'inscritos') }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Não há cursos disponíveis no momento.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
@endsection
