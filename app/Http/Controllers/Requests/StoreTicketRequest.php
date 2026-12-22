<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'priority' => ['required', 'string', Rule::in(array_keys(Ticket::PRIORITIES))],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre de la demande est obligatoire.',
            'title.min' => 'Le titre doit contenir au moins :min caractères.',
            'title.max' => 'Le titre ne peut pas dépasser :max caractères.',
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins :min caractères.',
            'priority.required' => 'Veuillez sélectionner une priorité.',
            'priority.in' => 'La priorité sélectionnée est invalide.',
        ];
    }
}