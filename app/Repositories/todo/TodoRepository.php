<?php

namespace App\Repositories\todo;

use App\Models\Todo;
use App\Repositories\BasePsqlRepository;

class TodoRepository extends BasePsqlRepository
{
    public function __construct(Todo $model)
    {
        parent::__construct($model);
    }
}
