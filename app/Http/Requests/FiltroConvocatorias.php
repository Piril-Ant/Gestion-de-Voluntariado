<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FiltroConvocatorias extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'buscar' => ['nullable', 'string', 'max:100'],
            'ong' => ['nullable', 'string', 'max:150'],
            'desde' => ['nullable', 'date'],
        ];
    }

    /** @return array<string, string> */
    public function filtros(): array
    {
        return [
            'buscar' => $this->string('buscar')->toString(),
            'ong' => $this->string('ong')->toString(),
            'desde' => $this->string('desde')->toString(),
        ];
    }
}
