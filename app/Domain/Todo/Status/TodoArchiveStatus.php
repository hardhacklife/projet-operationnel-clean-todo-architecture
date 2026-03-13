<?php

namespace App\Domain\Todo\Status;

use App\Domain\Todo\Contracts\TodoStatusAction;
use App\Models\Todo;

class TodoArchiveStatus implements TodoStatusAction
{
    public function supports(string $status): bool
    {
        return $status === 'archived';
    }

    public function handle(Todo $todo): void
    {
        $todo->status = 'archived';
        $todo->save();
    }
}

