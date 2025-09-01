<?php

namespace App\Http\Requests;

use App\Enums\CourseScormType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeployRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    public function all($keys = null)
    {
        $data = parent::all($keys);
        $data['environment'] = $this->route('environment');
        return $data;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'environment' => [
                Rule::in('staging', 'production')
            ]
        ];
    }
}
