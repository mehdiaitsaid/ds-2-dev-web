<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(Ticket::STATUSES))],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Veuillez choisir un statut.',
            'status.in' => 'Le statut choisi est invalide.',
        ];
    }
}
