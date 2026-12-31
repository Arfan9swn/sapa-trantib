<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class KelurahanRequest extends FormRequest
{
    /** Determine if the user is authorized to make this request. */
    public function authorize(): bool
    {
        return true; // Route is protected by the 'super_admin' middleware.
    }

    /** Get the validation rules that apply to the request. */
    public function rules(): array
    {
        $kelurahan = $this->route('kelurahan');

        $nama = Rule::unique('kelurahans', 'nama');
        $kode = Rule::unique('kelurahans', 'kode');

        if ($kelurahan) {
            $nama->ignore($kelurahan->kelurahan_id, 'kelurahan_id');
            $kode->ignore($kelurahan->kelurahan_id, 'kelurahan_id');
        }

        return [
            'nama'      => ['required', 'string', 'max:100', $nama],
            'kode'      => ['required', 'string', 'max:20', $kode],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /** Get custom attributes for validator errors. */
    public function attributes(): array
    {
        return [
            'nama'      => 'nama kelurahan',
            'kode'      => 'kode kelurahan',
            'is_active' => 'status aktif',
        ];
    }

    /** Prepare the data for validation. */
    protected function prepareForValidation(): void
    {
        $kode = $this->string('kode');
        $this->merge([
            'kode' => $kode ? Str::upper(trim($kode)) : null,
        ]);
    }
}
