<?php

namespace App\Domain\Todo\Status;

use App\Domain\Todo\Contracts\TodoStatusAction;
use App\Models\Todo;

class TodoPendingStatus implements TodoStatusAction
{
    public function supports(string $status): bool
    {
        return $status === 'pending';
    }

    public function handle(Todo $todo): void
    {
        $todo->status = 'pending';
        $todo->save();
    }
}

