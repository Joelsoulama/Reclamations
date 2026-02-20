<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignEnseignantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isDirecteurAcademique();
    }

    public function rules(): array
    {
        return [
            'enseignant_id' => 'required|exists:users,id',
            'commentaire' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'enseignant_id.required' => 'L\'enseignant est obligatoire',
            'enseignant_id.exists' => 'L\'enseignant sélectionné n\'existe pas',
        ];
    }
}
