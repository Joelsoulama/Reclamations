<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isEtudiant();
    }

    public function rules(): array
    {
        return [
            'objet' => 'required|string|max:255',
            'motif' => 'required|string|max:1000',
            'justification' => 'required|string|max:2000',
            'matiere_id' => 'required|exists:matieres,id',
            'note_concernee' => 'required|numeric|min:0|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'objet.required' => 'L\'objet est obligatoire',
            'motif.required' => 'Le motif est obligatoire',
            'justification.required' => 'La justification est obligatoire',
            'matiere_id.required' => 'La matière est obligatoire',
            'matiere_id.exists' => 'La matière sélectionnée n\'existe pas',
            'note_concernee.required' => 'La note concernée est obligatoire',
            'note_concernee.numeric' => 'La note doit être un nombre',
            'note_concernee.min' => 'La note doit être supérieure ou égale à 0',
            'note_concernee.max' => 'La note doit être inférieure ou égale à 20',
        ];
    }
}
