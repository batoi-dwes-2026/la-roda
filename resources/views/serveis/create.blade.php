@extends('layouts.app')

@section('title', __('serveis.titol_pagina'))

@section('content')
    <section class="seccio seccio-formulari" aria-labelledby="titol-formulari" lang="{{ app()->getLocale() }}">
        <div>
            <p class="etiqueta">{{ __('serveis.aportacio') }}</p>
            <h1 id="titol-formulari">{{ __('serveis.encapcalament') }}</h1>
            <p>{{ __('serveis.ajuda_duracio') }}</p>
        </div>

        <x-servei-formulari
            :action="route('serveis.store', ['lang' => app()->getLocale()])"
            :categories="$categories"
            :idioma="app()->getLocale()"
            :submit-label="__('serveis.publicar')"
        />
    </section>
@endsection
