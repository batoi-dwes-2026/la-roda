@extends('layouts.app')

@section('title', '503 · La Roda')

@section('content')
    <section class="seccio">
        <h1>503</h1>
        <p>{{ __('El servici no està disponible temporalment.') }}</p>
        <a href="{{ route('cataleg') }}">{{ __('Tornar al catàleg') }}</a>
    </section>
@endsection
