<form method="get" action="{{ url()->current() }}" class="selector-idioma">
    @foreach (request()->except('lang') as $clau => $valor)
        @if (is_scalar($valor))
            <input type="hidden" name="{{ $clau }}" value="{{ $valor }}">
        @endif
    @endforeach
    <label for="idioma">{{ __('Idioma') }}</label>
    <select id="idioma" name="lang">
        <option value="ca" lang="ca" @selected(app()->getLocale() === 'ca')>Valencià</option>
        <option value="es" lang="es" @selected(app()->getLocale() === 'es')>Castellano</option>
    </select>
    <button type="submit">{{ __('Canviar idioma') }}</button>
</form>
