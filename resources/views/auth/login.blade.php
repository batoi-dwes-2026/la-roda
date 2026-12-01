@extends('layouts.app')

@section('title', 'Iniciar sessió · La Roda')

@section('content')
    <section class="seccio seccio-formulari" aria-labelledby="titol-login">
        <div>
            <p class="etiqueta">Accés de membres</p>
            <h1 id="titol-login">Iniciar sessió</h1>
            <p>Usa un dels comptes demo reproduïbles del seeder.</p>
        </div>

        <form class="formulari" method="post" action="{{ route('login.store') }}">
            @csrf

            <label for="email">Correu electrònic</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}">

            <label for="password">Contrasenya</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <label class="camp-casella">
                <input name="remember" type="checkbox" value="1">
                Recorda la sessió en este navegador
            </label>

            <button class="boto" type="submit">Entrar</button>
        </form>
    </section>
@endsection
