<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'task' => ['sometimes','required','string','min:10','max:200'],
            'begindate' => ['sometimes','required','date'],
            'enddate' => ['sometimes','nullable','date'],
            'user_id' => ['sometimes','nullable','exists:users,id'],
            'project_id' => ['sometimes','required','exists:projects,id'],
            'activity_id' => ['sometimes','required','exists:activities,id'],
        ];
    }
}

