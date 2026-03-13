<?php

namespace App\Domain\Todo\Status;

use App\Domain\Todo\Contracts\TodoStatusAction;
use App\Models\Todo;

class TodoDoneStatus implements TodoStatusAction
{
    public function supports(string $status): bool
    {
        return $status === 'done';
    }

    public function handle(Todo $todo): void
    {
        $todo->status = 'done';
        $todo->save();
    }
}

