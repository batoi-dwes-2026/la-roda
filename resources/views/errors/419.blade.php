@extends('layouts.app')

@section('title', '419 · La Roda')

@section('content')
    <section class="seccio">
        <h1>419</h1>
        <p>{{ __('La sessió ha caducat. Torna a carregar la pàgina.') }}</p>
        <a href="{{ route('cataleg') }}">{{ __('Tornar al catàleg') }}</a>
    </section>
@endsection
