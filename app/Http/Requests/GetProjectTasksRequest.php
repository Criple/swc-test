<?php

namespace App\Http\Requests;

use App\Services\Tasks\DTO\GetProjectTasksDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class GetProjectTasksRequest extends FormRequest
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
            'status_id' => 'integer|exists:task_statuses,id',
            'end_date' => 'date',
            'user_id' => 'integer|exists:users,id'
        ];
    }

    /**
     * @throws \Exception
     */
    public function getData(): GetProjectTasksDTO
    {
        return new GetProjectTasksDTO(
            $this->route('project')?->id,
            $this->input('status_id'),
            $this->input('user_id'),
            $this->input('end_date') ? new \DateTimeImmutable($this->input('end_date')) : null,
        );
    }
}
