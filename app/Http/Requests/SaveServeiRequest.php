<?php

namespace App\Http\Requests;

use App\Models\Servei;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveServeiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        $servei = $this->route('servei');

        if ($user === null) {
            return false;
        }

        return ! $servei instanceof Servei || $user->can('update', $servei);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titol' => ['required', 'string', 'max:80'],
            'descripcio' => ['required', 'string', 'min:20', 'max:500'],
            'categoria' => ['required', 'string', Rule::in(array_keys(Servei::CATEGORIES))],
            'duracio_minuts' => ['required', 'integer', 'min:15', 'max:240', 'multiple_of:15'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'titol.required' => 'Indica un títol per al servici.',
            'titol.max' => 'El títol no pot superar els 80 caràcters.',
            'descripcio.required' => 'Explica en què consistix el servici.',
            'descripcio.min' => 'La descripció ha de tindre almenys 20 caràcters.',
            'descripcio.max' => 'La descripció no pot superar els 500 caràcters.',
            'categoria.required' => 'Selecciona una categoria.',
            'categoria.in' => 'La categoria seleccionada no és vàlida.',
            'duracio_minuts.required' => 'Indica la duració aproximada.',
            'duracio_minuts.integer' => 'La duració ha de ser un nombre enter de minuts.',
            'duracio_minuts.min' => 'La duració mínima és de 15 minuts.',
            'duracio_minuts.max' => 'La duració màxima és de 240 minuts.',
            'duracio_minuts.multiple_of' => 'La duració ha d’avançar en blocs de 15 minuts.',
        ];
    }
}
