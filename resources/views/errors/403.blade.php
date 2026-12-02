@extends('layouts.app')

@section('title', '403 · La Roda')

@section('content')
    <section class="seccio">
        <h1>403</h1>
        <p>{{ __('No tens permís per accedir a esta pàgina.') }}</p>
        <a href="{{ route('cataleg') }}">{{ __('Tornar al catàleg') }}</a>
    </section>
@endsection
