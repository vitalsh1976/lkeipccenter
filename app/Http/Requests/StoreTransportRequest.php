<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransportRequest extends FormRequest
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
            'car_number' => 'required:string',
            'car_model' => 'string|nullable',
            'access_mode' => 'required:string',
            'target_user' => 'exclude_unless:access_mode,Разовый въезд|required|integer',
            'date_in' => 'exclude_unless:access_mode,Разовый въезд,Погрузка / разгрузка|required|date',
            'time_in' => 'exclude_unless:access_mode,Разовый въезд,Погрузка / разгрузка|required|date_format:H:i',
            'time_out' => 'exclude_unless:access_mode,Разовый въезд,Погрузка / разгрузка|required|date_format:H:i',
            // 'long' => 'exclude_unless:access_mode,Разовый въезд|required|string',

            'owner_id' => 'exclude_unless:access_mode,"Постоянный автомобиль"|required|integer',

            'organization' => 'exclude_unless:is_external,1|required|string',
            'type_of_cargo' => 'nullable|string',
            'load_zone' => 'nullable|string',
            'responsible_employee' => 'exclude_unless:access_mode,Погрузка / разгрузка|required|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'car_number.required'   => 'Укажите гос. номер автомобиля',
            'target_user' => 'Выберите К кому / за кем приехал',
            'date_in' => 'Укажите дату въезда',
            'time_in' => 'Укажите время въезда',
            'long' => 'Укажите время действия разрешения',
            'responsible_employee' => 'Выберите ответственного сотрудника',
            'organization' => 'Укажите организацию',
            'owner_id' => 'Выберите владельца транспорта',
            'time_out' => 'Укажите время выезда',
        ];
    }
}
