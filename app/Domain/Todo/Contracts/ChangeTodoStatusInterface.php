<?php

namespace App\Domain\Todo\Contracts;

interface ChangeTodoStatusInterface
{
    public function handle(int $todoId, string $status): void;
}

