<?php

namespace App\Domain\Todo\Services;

use App\Domain\Todo\Contracts\ChangeTodoStatusInterface;
use App\Domain\Todo\Contracts\TodoStatusAction;
use App\Repositories\todo\TodoRepository;

class ChangeTodoStatusService implements ChangeTodoStatusInterface
{
    public function __construct(
        protected TodoRepository $todoRepository,
        /** @var iterable<TodoStatusAction> */
        protected iterable $actions,
    ) {
    }

    public function handle(int $todoId, string $status): void
    {
        $todo = $this->todoRepository->getById($todoId);

        foreach ($this->actions as $action) {
            if ($action->supports($status)) {
                $action->handle($todo);
                return;
            }
        }

        throw new \InvalidArgumentException("Le status [{$status}] n'est pas supporté.");
    }
}

