@props([
    'action',
    'categories',
    'method' => 'POST',
    'servei' => null,
    'submitLabel',
])

<form method="post" action="{{ $action }}" {{ $attributes->merge(['class' => 'formulari']) }}>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label for="titol">Títol del servici</label>
    <input id="titol" name="titol" maxlength="80" required value="{{ old('titol', $servei?->titol) }}">

    <label for="descripcio">Descripció</label>
    <textarea id="descripcio" name="descripcio" maxlength="500" required>{{ old('descripcio', $servei?->descripcio) }}</textarea>

    <label for="categoria">Categoria</label>
    <select id="categoria" name="categoria" required>
        <option value="">Selecciona</option>
        @foreach ($categories as $valor => $etiqueta)
            <option value="{{ $valor }}" @selected(old('categoria', $servei?->categoria) === $valor)>{{ $etiqueta }}</option>
        @endforeach
    </select>

    <label for="duracio_minuts">Duració aproximada</label>
    <input
        id="duracio_minuts"
        name="duracio_minuts"
        type="number"
        min="15"
        max="240"
        step="15"
        required
        value="{{ old('duracio_minuts', $servei?->duracio_minuts ?? 60) }}"
    >

    <button class="boto" type="submit">{{ $submitLabel }}</button>
</form>
