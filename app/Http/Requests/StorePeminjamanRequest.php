<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePeminjamanRequest extends FormRequest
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
        return [
            'buku_id' => [
                'required',
                'integer',
                Rule::exists('buku', 'id')->where(fn ($query) => $query->where('stok', '>', 0)),
            ],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
