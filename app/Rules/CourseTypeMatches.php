<?php

namespace App\Rules;

use App\Models\Course;
use Illuminate\Contracts\Validation\Rule;

class CourseTypeMatches implements Rule
{
    protected string $courseType;

    /**
     * Create a new rule instance.
     *
     * @param string $courseType
     * @return void
     */
    public function __construct(string $courseType)
    {
        $this->courseType = $courseType;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $valueArr = json_decode($value);
        return Course::whereIn('id', $valueArr)
            ->get()
            ->every(fn($course) => $course->course_type === $this->courseType);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'All courses must match the selected course type.';
    }
}
