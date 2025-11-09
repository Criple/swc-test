<?php

namespace App\Http\Requests;

use App\Services\Tasks\DTO\UpdateTaskDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_id' => 'required|integer|exists:projects,id',
            'status_id' => 'required|integer|exists:task_statuses,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'end_date' => 'date',
            'user_id' => 'required|integer|exists:users,id',
            'attachment' => 'file|mimes:jpeg,jpg,png|max:2000'
        ];
    }

    /**
     * @throws \Exception
     */
    public function getData(): UpdateTaskDTO
    {
        return new UpdateTaskDTO(
            $this->route('task')?->id,
            $this->input('project_id'),
            $this->input('status_id'),
            $this->input('name'),
            $this->input('description'),
            $this->input('user_id'),
            new \DateTimeImmutable($this->input('end_date')),
            $this->file('attachment')
        );
    }
}
