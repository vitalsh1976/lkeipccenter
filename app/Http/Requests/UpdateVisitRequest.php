<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVisitRequest extends FormRequest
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
            'start_time' => ['required', 'date_format:H:i:s,H:i'],
            'end_time' => ['required', 'date_format:H:i:s,H:i'],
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
            'visitors.*.name' => ['nullable', 'string', 'max:255'],
            'organization.required'   => 'Укажите организацию',
            'visit_date.required'   => 'Укажите дату визита',
            'start_time.required'   => 'Укажите время начала визита',
            'end_time.required'   => 'Укажите время окончания визита',
            'target_user.required'   => 'Не выбран пользователь к которому идет посетитель',
            'car_number.required'   => 'Укажите гос. номер автомобиля',
            'email' => 'email:rfc,dns',
            'phone' => 'nullable|string',
        ];
    }
}
