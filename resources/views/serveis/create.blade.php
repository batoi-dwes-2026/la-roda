@extends('layouts.app')

@section('title', 'Oferir un servici · La Roda')

@section('content')
    <section class="seccio seccio-formulari" aria-labelledby="titol-formulari">
        <div>
            <p class="etiqueta">La teua aportació</p>
            <h1 id="titol-formulari">Què pots compartir?</h1>
            <p>La duració determina el cost: fins a 60 minuts, 1 token; fins a 120, 2; i fins a 240, 3.</p>
        </div>

        <x-servei-formulari
            :action="route('serveis.store')"
            :categories="$categories"
            submit-label="Publicar servici"
        />
    </section>
@endsection
