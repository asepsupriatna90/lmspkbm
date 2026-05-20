<?php

namespace Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KelasRequest extends FormRequest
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
        $kelasId = $this->route('kelas') ? $this->route('kelas')->id : null;

        return [
            'nama' => [
                'required',
                'string',
                'max:255',
                'unique:classrooms,nama,' . $kelasId,
            ],
            'paket_id' => 'required|exists:pakets,id',
            'semester_id' => 'required|exists:semesters,id',
            'tutor_id' => 'nullable|exists:users,id',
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
            'nama' => 'Nama Kelas',
            'paket_id' => 'Paket',
            'semester_id' => 'Semester',
            'tutor_id' => 'Tutor',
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
            'nama.unique' => 'Nama kelas sudah ada.',
        ];
    }
}