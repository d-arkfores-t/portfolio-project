<?php

namespace App\Http\Requests;

use App\Enums\ClientTierEnum;
use App\Enums\LicenceTypeEnum;
use App\Models\OrderItem;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', OrderItem::class);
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
            'order_id' => 'required|string',
            'client_id' => 'required|string|exists:client,id',
            'name' => 'required|string|min:3|max:100',
            'order_type' => 'required|in:platform,bundle,course,connector',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'required_if:order_type,platform|date|after:contract_start_date',
            'platform_name' => 'required_unless:platform,null|string|nullable',
            'platform_web_address' => 'nullable|url:http,https',
            'platform' => [
                'required_if:order_type,platform',
                'nullable',
                'string',
                Rule::in(ClientTierEnum::values())
            ],
            'licence_type' => [
                'required_with:total_licences',
                'string',
                Rule::in(LicenceTypeEnum::values())
            ],
            'total_licences' => 'required_without:platform|integer|gt:0',
            'courses' => 'required_if:order_type,course|exists:course,id',
            'course_type' => 'required_with:courses|string|exists:course_type,id',
            'bundle_id' => 'required_if:order_type,bundle|string|exists:bundle,id',
        ];
    }
}
