@extends('layouts.app')

@section('title', 'Catàleg · La Roda')

@section('content')
    <section class="hero">
        <p class="etiqueta">Comunitat</p>
        <h1>Compartim temps,<br><em>multipliquem habilitats.</em></h1>
        <p>Este catàleg es llig de la base de dades de La Roda.</p>
        @auth
            <p><strong>{{ $membreActual->name }}</strong> té {{ $membreActual->saldo_tokens }} tokens disponibles.</p>
            <a class="boto" href="{{ route('serveis.create') }}">Oferir una habilitat</a>
        @else
            <p>Inicia sessió per oferir o sol·licitar una habilitat.</p>
            <a class="boto" href="{{ route('login') }}">Iniciar sessió</a>
        @endauth
    </section>

    <section class="seccio" aria-labelledby="titol-cataleg">
        <div class="titol-seccio">
            <div>
                <p class="etiqueta">Servicis actius</p>
                <h2 id="titol-cataleg">Què compartix la comunitat?</h2>
            </div>
            <p>{{ $serveis->count() }} habilitats</p>
        </div>

        <div class="graella-serveis">
            @forelse ($serveis as $servei)
                <article class="targeta-servei">
                    <div class="targeta-cap">
                        <span class="categoria">{{ \App\Models\Servei::CATEGORIES[$servei->categoria] }}</span>
                        <span class="preu">{{ $servei->cost_tokens }} {{ $servei->cost_tokens === 1 ? 'token' : 'tokens' }}</span>
                    </div>
                    <h3>{{ $servei->titol }}</h3>
                    <p>{{ $servei->descripcio }}</p>
                    <dl>
                        <div><dt>Oferix</dt><dd>{{ $servei->oferent->name }}</dd></div>
                        <div><dt>Duració</dt><dd>{{ $servei->duracio_minuts }} min</dd></div>
                    </dl>

                    @auth
                        @can('update', $servei)
                            <p class="estat-targeta">Este servici és teu.</p>
                            <div class="accions-targeta">
                                <a class="boto boto-secundari" href="{{ route('serveis.edit', $servei) }}">Editar</a>
                                @can('delete', $servei)
                                    <form method="post" action="{{ route('serveis.destroy', $servei) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="boto boto-perill" type="submit">Eliminar</button>
                                    </form>
                                @endcan
                            </div>
                        @else
                            @if ($servei->intercanvis->isNotEmpty())
                                <p class="estat-targeta">Ja l’has sol·licitat.</p>
                            @elseif ($membreActual->saldo_tokens < $servei->cost_tokens)
                                <p class="estat-targeta">No tens prou tokens.</p>
                            @else
                                <form method="post" action="{{ route('intercanvis.store', $servei) }}">
                                    @csrf
                                    <button class="boto" type="submit">Sol·licitar servici</button>
                                </form>
                            @endif
                        @endcan
                    @endauth
                </article>
            @empty
                <p class="buit">Encara no hi ha servicis actius.</p>
            @endforelse
        </div>
    </section>

    @auth
        <section class="seccio" aria-labelledby="titol-intercanvis">
        <div class="titol-seccio">
            <div>
                <p class="etiqueta">Seguiment</p>
                <h2 id="titol-intercanvis">Intercanvis de {{ $membreActual->name }}</h2>
            </div>
        </div>

        <div class="llista-intercanvis">
            @forelse ($intercanvis as $intercanvi)
                <article>
                    <div>
                        <span class="estat">{{ $intercanvi->estat }}</span>
                        <h3>{{ $intercanvi->servei->titol }}</h3>
                        <p>
                            @if ($intercanvi->servei->user_id === $membreActual->id)
                                Ho sol·licita {{ $intercanvi->sollicitant->name }}
                            @else
                                Ho oferix {{ $intercanvi->servei->oferent->name }}
                            @endif
                            · {{ $intercanvi->servei->cost_tokens }} tokens
                        </p>
                    </div>

                    @if ($intercanvi->estat === 'pendent')
                        @can('complete', $intercanvi)
                            <form method="post" action="{{ route('intercanvis.complete', $intercanvi) }}">
                                @csrf
                                @method('PATCH')
                                <button class="boto" type="submit">Marcar completat</button>
                            </form>
                        @endcan
                    @endif
                </article>
            @empty
                <p class="buit">Encara no participes en cap intercanvi.</p>
            @endforelse
        </div>
        </section>
    @endauth
@endsection
