<?php

namespace Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $paketId = $this->route('paket') ? $this->route('paket')->id : null;

        return [
            'nama' => [
                'required',
                'string',
                'max:255',
                'unique:pakets,nama,' . $paketId,
            ],
            'kode' => [
                'required',
                'string',
                'max:50',
                'unique:pakets,kode,' . $paketId,
                'regex:/^[A-Z0-9\-_]+$/',
            ],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'nama' => 'Nama Paket',
            'kode' => 'Kode Paket',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'nama.unique' => 'Nama paket sudah ada.',
            'kode.unique' => 'Kode paket sudah ada.',
            'kode.regex' => 'Kode paket hanya boleh berisi huruf besar, angka, dash, dan underscore.',
        ];
    }
}