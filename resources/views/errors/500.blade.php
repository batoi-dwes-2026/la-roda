@extends('layouts.app')

@section('title', '500 · La Roda')

@section('content')
    <section class="seccio">
        <h1>500</h1>
        <p>{{ __('S’ha produït un error. Torna a provar-ho més tard.') }}</p>
        <a href="{{ route('cataleg') }}">{{ __('Tornar al catàleg') }}</a>
    </section>
@endsection
