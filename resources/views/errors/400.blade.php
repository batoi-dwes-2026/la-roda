@extends('layouts.app')

@section('title', '400 · La Roda')

@section('content')
    <section class="seccio">
        <h1>400</h1>
        <p>{{ __('La petició no és vàlida.') }}</p>
        <a href="{{ route('cataleg') }}">{{ __('Tornar al catàleg') }}</a>
    </section>
@endsection
