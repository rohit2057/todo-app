<?php

namespace App\Actions\Todo;

use App\Models\Todo;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CreateTodoAction
{
    public function execute(array $data): Todo
    {
        $validator = Validator::make($data, [
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'is_completed' => 'boolean',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $payload = Arr::only($data, ['title', 'description', 'date', 'is_completed']);

        return Todo::create($payload);
    }
}
