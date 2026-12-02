@extends('layouts.app')

@section('title', '404 · La Roda')

@section('content')
    <section class="seccio">
        <h1>404</h1>
        <p>{{ __('No hem trobat esta pàgina.') }}</p>
        <a href="{{ route('cataleg') }}">{{ __('Tornar al catàleg') }}</a>
    </section>
@endsection
