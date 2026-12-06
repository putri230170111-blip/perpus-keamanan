<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'catatan' => ['nullable', 'string', 'max:5000'],
        ];

        if ($this->user()?->isAdmin()) {
            $rules['status'] = [
                'required',
                Rule::in(['dipinjam', 'dikembalikan']),
            ];
        }

        return $rules;
    }
}
