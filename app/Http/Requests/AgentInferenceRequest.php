<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgentInferenceRequest extends FormRequest
{
    /**
     * Tous les utilisateurs sont autorisés à utiliser cet endpoint.
     * Adaptez cette méthode si vous souhaitez ajouter une authentification.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation de la requête.
     */
    public function rules(): array
    {
        return [
            'input_as_text' => ['required', 'string', 'min:1', 'max:4000'],
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'input_as_text.required' => 'Le champ "input_as_text" est obligatoire.',
            'input_as_text.string'   => 'Le champ "input_as_text" doit être une chaîne de caractères.',
            'input_as_text.min'      => 'Le message ne peut pas être vide.',
            'input_as_text.max'      => 'Le message ne peut pas dépasser 4000 caractères.',
        ];
    }
}
