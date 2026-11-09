@extends('layouts.app')

@section('title', 'Oferir un servici · La Roda')

@section('content')
    <section class="seccio seccio-formulari" aria-labelledby="titol-formulari">
        <div>
            <p class="etiqueta">La teua aportació</p>
            <h1 id="titol-formulari">Què pots compartir?</h1>
            <p>La duració determina el cost: fins a 60 minuts, 1 token; fins a 120, 2; i fins a 240, 3.</p>
        </div>

        <form class="formulari" method="post" action="{{ route('serveis.store') }}">
            @csrf

            <label for="titol">Títol del servici</label>
            <input id="titol" name="titol" maxlength="80" required value="{{ old('titol') }}">

            <label for="descripcio">Descripció</label>
            <textarea id="descripcio" name="descripcio" maxlength="500" required>{{ old('descripcio') }}</textarea>

            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria" required>
                <option value="">Selecciona</option>
                @foreach ($categories as $valor => $etiqueta)
                    <option value="{{ $valor }}" @selected(old('categoria') === $valor)>{{ $etiqueta }}</option>
                @endforeach
            </select>

            <label for="duracio_minuts">Duració aproximada</label>
            <input id="duracio_minuts" name="duracio_minuts" type="number" min="15" max="240" step="15" required value="{{ old('duracio_minuts', 60) }}">

            <button class="boto" type="submit">Publicar servici</button>
        </form>
    </section>
@endsection
