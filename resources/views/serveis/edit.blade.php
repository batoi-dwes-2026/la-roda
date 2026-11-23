@extends('layouts.app')

@section('title', 'Editar un servici · La Roda')

@section('content')
    <section class="seccio seccio-formulari" aria-labelledby="titol-formulari">
        <div>
            <p class="etiqueta">Manteniment</p>
            <h1 id="titol-formulari">Edita {{ $servei->titol }}</h1>
            <p>PUT substituïx tots els camps editables del recurs i torna a calcular el cost segons la duració.</p>
        </div>

        <x-servei-formulari
            :action="route('serveis.update', $servei)"
            :categories="$categories"
            method="PUT"
            :servei="$servei"
            submit-label="Guardar canvis"
        />
    </section>
@endsection
