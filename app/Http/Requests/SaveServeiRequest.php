<?php

namespace App\Http\Requests;

use App\Models\Servei;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Filtra les peticions abans d’arribar al controlador: authorize() decidix qui
 * pot actuar i rules() comprova els camps. El cost es calcula al servidor.
 */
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
        $idioma = app()->getLocale();

        return __('serveis.validacio', locale: $idioma);
    }
}
