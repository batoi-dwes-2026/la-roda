{{-- El formulari envia les credencials a Fortify. @csrf protegix la petició
    i els errors de validació tornen amb la sessió a esta vista. --}}
@extends('layouts.app')

@section('title', __('Iniciar sessió · La Roda'))

@section('content')
    <section class="seccio seccio-formulari" aria-labelledby="titol-login">
        <div>
            <p class="etiqueta">{{ __('Accés de membres') }}</p>
            <h1 id="titol-login">{{ __('Iniciar sessió') }}</h1>
            <p>{{ __('Usa un dels comptes demo reproduïbles del seeder.') }}</p>
        </div>

        <form class="formulari" method="post" action="{{ route('login.store') }}">
            @csrf

            <label for="email">{{ __('Correu electrònic') }}</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}">

            <label for="password">{{ __('Contrasenya') }}</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <label class="camp-casella">
                <input name="remember" type="checkbox" value="1">
                {{ __('Recorda la sessió en este navegador') }}
            </label>

            <button class="boto" type="submit">{{ __('Entrar') }}</button>
        </form>
    </section>
@endsection
