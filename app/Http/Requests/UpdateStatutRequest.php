<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'statut' => 'required|in:recevable,non_recevable,en_cours,validee,rejetee',
            'commentaire' => 'nullable|string|max:1000',
            'nouvelle_note' => 'required_if:statut,validee|nullable|numeric|min:0|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'statut.required' => 'Le statut est obligatoire',
            'statut.in' => 'Le statut sélectionné est invalide',
            'nouvelle_note.required_if' => 'La nouvelle note est obligatoire pour valider',
            'nouvelle_note.numeric' => 'La note doit être un nombre',
            'nouvelle_note.min' => 'La note doit être supérieure ou égale à 0',
            'nouvelle_note.max' => 'La note doit être inférieure ou égale à 20',
        ];
    }
}
