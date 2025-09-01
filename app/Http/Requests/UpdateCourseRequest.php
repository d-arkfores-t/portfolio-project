<?php

namespace App\Http\Requests;

use App\Models\Course;
use App\Models\CourseType;
use App\Services\ConnectorService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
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
        $course = $this->route('course');
        return $course instanceof Course && $this->user()->can('update', $course);
    }

    /**
     * Prep operations before validation runs
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $rules = $this->rules();
        $ruleKeys = implode(',', array_keys($rules));

        $validator = Validator::make($this->request->all(), $rules + [
            'parameters' => "required_without_all:$ruleKeys"
        ], [
            'required_without_all' => 'At least one parameter must be present to update.'
        ]);

        $this->setValidator($validator);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * TODO: Look into merging this with CreateCourseRequest as they are very similar
     *
     * @return array
     */
    public function rules(): array
    {
        $scormPackages = $this->scormConnectorService->getScormPackages() ?? [];
        $scormPath = $this->request->get('scorm_package');
        $scormPath = $scormPath ?? $this->route('course')->scorm_package;

        $scormModules = $this->scormConnectorService->getModuleNamesForScormPath($scormPath) ?? [];

        return [
            'name' => 'sometimes|min:3|max:100',
            'short_name' => 'sometimes|min:3|max:100',
            'reference_code' => 'sometimes|min:3|max:100|unique:'. Course::class,
            'course_type' => 'sometimes|nullable|min:3|max:100|exists:'. CourseType::class .',id',
            'scorm_package' => [
                'required_with:scorm_assessment',
                'sometimes',
                'nullable',
                'min:1',
                'max:100',
                Rule::in($scormPackages),
            ],
            'scorm_assessment' => [
                'sometimes',
                'min:1',
                'max:100',
                Rule::in($scormModules),
            ],
        ];
    }
}
