<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeCreateRequest extends FormRequest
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


    public function rules()
    {
        $rules=  Employee::$rules;
        $rules['image'].='|required';
        $rules['password'] = 'required|string|min:6';
        return $rules;
    }

    public function messages()
    {
        return
            [
                'required' => __('validation.required'),
                'string' => __('validation.string'),
                'email' => __('validation.email'),
                'max' => __('validation.max'),
                'min' => __('validation.min'),
                'same' => __('validation.confirmed'),
                'exists' => __('validation.exists'),
                'not_in' => __('validation.not_in')
            ];
    }
}
