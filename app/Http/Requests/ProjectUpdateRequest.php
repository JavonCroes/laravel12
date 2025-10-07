<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Het resource-parameter heet 'project'
        $project = $this->route('project'); // Model of id

        return [
            'name' => [
                'required','string','min:5','max:45',
                Rule::unique('projects','name')->ignore(is_object($project) ? $project->id : $project),
            ],
            'description' => ['required','string'],
        ];
    }
}
