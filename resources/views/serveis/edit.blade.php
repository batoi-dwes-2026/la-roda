@extends('layouts.app')

@section('title', __('Editar un servici · La Roda'))

@section('content')
    <section class="seccio seccio-formulari" aria-labelledby="titol-formulari">
        <div>
            <p class="etiqueta">{{ __('Manteniment') }}</p>
            <h1 id="titol-formulari">{{ __('Edita') }} {{ $servei->titol }}</h1>
            <p>{{ __('PUT substituïx tots els camps editables del recurs i torna a calcular el cost segons la duració.') }}</p>
        </div>

        <x-servei-formulari
            :action="route('serveis.update', $servei)"
            :categories="$categories"
            method="PUT"
            :servei="$servei"
            :submit-label="__('Guardar canvis')"
        />
    </section>
@endsection
