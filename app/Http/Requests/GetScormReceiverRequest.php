<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetScormReceiverRequest extends FormRequest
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
            'enrollID' => 'string|max:245|required',
            'connectorHost' => 'url|required',
            'org' => 'string|max:50|required',
            'lessonID' => 'string|max:50|required',
            'windowTitle' => 'string|max:100|required',
            'token' => 'string|max:100|required',
            'redirectTo' => 'string|max:100|required',
            'lmsHost' => 'url|required',
        ];
    }
}
