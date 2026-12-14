@props(['curso'])

<article {{ $attributes->merge(['class' => 'cartao']) }}>
    <span class="etiqueta etiqueta-{{ $curso->area?->slug ?? 'sem-area' }}">
        {{ $curso->area?->nome ?? 'Sem área' }}
    </span>

    <h3>
        <a href="{{ route('cursos.show', $curso->id) }}">
            {{ $curso->nome }}
        </a>
    </h3>

    <p>
        {{ $curso->descricao }} · {{ $curso->vagas }} vagas
    </p>
    
</article>