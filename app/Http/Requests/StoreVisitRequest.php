<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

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
            // 'visitor' => 'required|string',
            'visitors' => [
                'required',
                'array',
                'min:1',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $hasAtLeastOneName = collect($value)->contains(
                        fn($visitor) => is_array($visitor) && filled($visitor['name'] ?? null)
                    );

                    if (! $hasAtLeastOneName) {
                        $fail('Необходимо указать имя хотя бы одного посетителя.');
                    }
                    $hasAtLeastOneEmail = collect($value)->contains(
                        fn($visitor) => is_array($visitor) && filled($visitor['email'] ?? null)
                    );
                    if (! $hasAtLeastOneEmail) {
                        $fail('Необходимо указать хотя бы один email посетителя.');
                    }
                },
            ],
            'visitors.*.name' => ['nullable', 'string', 'max:255'],

            'visitors.*.email' => ['nullable', 'email:rfc,dns'],
            'organization' => 'required|string',
            'visit_date' => 'required|date',
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'target_user' => 'required|integer',
            'visit_purpose' => 'nullable|string',
            'is_transport' => 'nullable|boolean',
            // 'email' => 'email:rfc,dns',
            'phone' => 'nullable|string',

            'car_number' => ['exclude_unless:is_transport,1', 'required', 'string'],
            // 'car_number' => ['required_if:transport_id,1', 'nullable', 'string'],
            'car_model' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [

            'visitors.required'        => 'Добавьте хотя бы одного посетителя.',
            'visitors.*.name.string'   => 'Имя посетителя должно быть строкой.',
            'visitors.*.name.max'      => 'Имя посетителя не должно превышать 255 символов.',
            'organization.required'   => 'Укажите организацию',
            'visit_date.required'   => 'Укажите дату визита',
            'start_time.required'   => 'Укажите время начала визита',
            'end_time.required'   => 'Укажите время окончания визита',
            'target_user.required'   => 'Не выбран пользователь к которому идет посетитель',
            'car_number.required'   => 'Укажите гос. номер автомобиля',
            'email.email' => 'Укажите реальный адрес электронной почты'
        ];
    }

}
