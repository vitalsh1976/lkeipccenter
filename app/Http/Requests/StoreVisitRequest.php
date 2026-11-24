<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreVisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'visitor' => 'required|string',
            'organization' => 'required|string',
            'visit_date' => 'required|date',
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'target_user' => 'required|integer',
            'visit_purpose' => 'nullable|string',
            'is_transport' => 'nullable|boolean',

            'car_number' => ['exclude_unless:is_transport,1', 'required', 'string'],
            // 'car_number' => ['required_if:transport_id,1', 'nullable', 'string'],
            'car_model' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'visitor.required'   => 'Укажите данные посетителя',
            'organization.required'   => 'Укажите организацию',
            'visit_date.required'   => 'Укажите дату визита',
            'start_time.required'   => 'Укажите время начала визита',
            'end_time.required'   => 'Укажите время окончания визита',
            'target_user.required'   => 'Не выбран пользователь к которому идет посетитель',
            'car_number.required'   => 'Укажите гос. номер автомобиля',
        ];
    }
}
