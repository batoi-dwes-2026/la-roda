@props([
    'action',
    'categories',
    'idioma' => app()->getLocale(),
    'method' => 'POST',
    'servei' => null,
    'submitLabel',
])

<form method="post" action="{{ $action }}" {{ $attributes->merge(['class' => 'formulari']) }}>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label for="titol">{{ __('serveis.titol', locale: $idioma) }}</label>
    <input id="titol" name="titol" maxlength="80" required value="{{ old('titol', $servei?->titol) }}">

    <label for="descripcio">{{ __('serveis.descripcio', locale: $idioma) }}</label>
    <textarea id="descripcio" name="descripcio" maxlength="500" required>{{ old('descripcio', $servei?->descripcio) }}</textarea>

    <label for="categoria">{{ __('serveis.categoria', locale: $idioma) }}</label>
    <select id="categoria" name="categoria" required>
        <option value="">{{ __('serveis.selecciona', locale: $idioma) }}</option>
        @foreach (array_keys($categories) as $valor)
            <option value="{{ $valor }}" @selected(old('categoria', $servei?->categoria) === $valor)>{{ __('serveis.categories.'.$valor, locale: $idioma) }}</option>
        @endforeach
    </select>

    <label for="duracio_minuts">{{ __('serveis.duracio', locale: $idioma) }}</label>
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
