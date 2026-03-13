<?php

namespace App\Domain\Todo\Contracts;

use App\Models\Todo;

interface TodoStatusAction
{
    /**
     * Indique si cette action sait gérer le statut demandé.
     */
    public function supports(string $status): bool;

    /**
     * Applique le changement de statut au todo donné.
     */
    public function handle(Todo $todo): void;
}

