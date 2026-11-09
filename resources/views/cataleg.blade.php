@extends('layouts.app')

@section('title', 'Catàleg · La Roda')

@section('content')
    <section class="hero">
        <p class="etiqueta">Comunitat</p>
        <h1>Compartim temps,<br><em>multipliquem habilitats.</em></h1>
        <p>Este catàleg es llig de la base de dades de La Roda.</p>
        <a class="boto" href="{{ route('serveis.create') }}">Oferir una habilitat</a>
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
                </article>
            @empty
                <p class="buit">Encara no hi ha servicis actius.</p>
            @endforelse
        </div>
    </section>
@endsection
