<?php

namespace App\Http\Requests;

use App\Enums\ConnectorTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConnectorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'course_id' => 'required_without:bundle_id|int|exists:course,id',
            'bundle_id' => 'required_without:course_id|string|exists:bundle,id',
            'type' => [
                'required',
                'string',
                Rule::in(ConnectorTypeEnum::values())
            ],
            'client_id' => 'required|string|exists:client,id',
            'order_item_ids' => 'sometimes|array|exists:order_item,id',
        ];
    }
}
