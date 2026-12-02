@extends('layouts.app')

@section('title', '429 · La Roda')

@section('content')
    <section class="seccio">
        <h1>429</h1>
        <p>{{ __('Massa peticions. Torna a provar-ho més tard.') }}</p>
        <a href="{{ route('cataleg') }}">{{ __('Tornar al catàleg') }}</a>
    </section>
@endsection
