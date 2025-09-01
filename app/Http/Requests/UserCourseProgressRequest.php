<?php

namespace App\Http\Requests;

use App\Enums\ScormLessonStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserCourseProgressRequest extends FormRequest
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
            'lesson_id' => 'required|string|max:200',
            'platform_user_id' => 'required|string|max:200',
            'platform_user_name' => 'required|string|max:50',
            'progress_data' => 'required_without:lesson_status|nullable|string|max:10000',
            'lesson_status' => [
                Rule::in(ScormLessonStatusEnum::values()),
                'required_without:progress_data',
                'string',
            ],
        ];
    }
}
