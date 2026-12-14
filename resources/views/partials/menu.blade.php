<header class="topo">
    <div class="contentor">
        <nav aria-label="Navegação Principal">
            <a href="{{ route('inicio') }}" class="marca">
                {{ config('app.name') }}
            </a>

            <ul>
                <li>
                    <a href="{{ route('inicio') }}"
                       @if(request()->routeIs('inicio'))
                           aria-current="page"
                       @endif>
                        Início
                    </a>
                </li>

                <li>
                    <a href="{{ route('cursos.index') }}"
                       @if(request()->routeIs('cursos.*'))
                           aria-current="page"
                       @endif>
                        Cursos
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>