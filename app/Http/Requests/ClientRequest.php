<?php

namespace App\Http\Requests;

use App\Enums\ClientTierEnum;
use App\Enums\PlatformEnum;
use App\Models\Client;
use App\Models\Platform;
use App\Policies\ClientPolicy;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Client::class);
    }

    /**
     * Throws detailed error if validation fails
     *
     * @param Validator $validator
     * @return mixed
     * @throws ValidationException
     */
    protected function failedValidation(Validator $validator): mixed
    {
        throw (new ValidationException($validator))
            ->errorBag($this->errorBag);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|unique:' . Client::class,
            'created_at' => 'required|date',
            'platform_web_address' => 'nullable|url|unique:' . Platform::class . ',web_address',
            'tier' => [
                'sometimes',
                Rule::in(ClientTierEnum::values())
            ],
            'notes' => 'present',
        ];
    }
}
