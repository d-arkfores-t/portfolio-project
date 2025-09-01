<?php

namespace App\Http\Requests;

use App\Models\Course;
use App\Models\CourseType;
use App\Services\ConnectorService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateCourseRequest extends FormRequest
{
    public ConnectorService $scormConnectorService;

    public function __construct(ConnectorService $scormConnectorService, array $query = [], array $request = [], array $attributes = [], array $cookies = [], array $files = [], array $server = [], $content = null)
    {
        parent::__construct($query, $request, $attributes, $cookies, $files, $server, $content);
        $this->scormConnectorService = $scormConnectorService;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Course::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $scormPackages = $this->scormConnectorService->getScormPackages() ?? [];
        $scormModules = $this->scormConnectorService->getModuleNamesForScormPath($this->input('scorm_package')) ?? [];

        return [
            'name' => 'min:3|max:100',
            'short_name' => 'min:3|max:100',
            'reference_code' => 'min:3|max:100|unique:'. Course::class,
            'course_type' => 'min:3|max:100|exists:'. CourseType::class .',id',
            'scorm_package' => [
                'nullable',
                'min:1',
                'max:100',
                Rule::in($scormPackages),
            ],
            'scorm_assessment' => [
                'nullable',
                'min:1',
                'max:100',
                Rule::in($scormModules),
            ],
        ];
    }
}
