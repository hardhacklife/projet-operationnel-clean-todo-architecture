<?php

namespace App\Providers;

use App\Domain\Todo\Contracts\ChangeTodoStatusInterface;
use App\Domain\Todo\Contracts\TodoStatusAction;
use App\Domain\Todo\Services\ChangeTodoStatusService;
use App\Domain\Todo\Status\TodoArchiveStatus;
use App\Domain\Todo\Status\TodoDoneStatus;
use App\Domain\Todo\Status\TodoPendingStatus;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ChangeTodoStatusInterface::class, ChangeTodoStatusService::class);

        $this->app->tag(
            [
                TodoPendingStatus::class,
                TodoDoneStatus::class,
                TodoArchiveStatus::class,
            ],
            'todo.status.actions'
        );

        $this->app->when(ChangeTodoStatusService::class)
            ->needs('$actions')
            ->giveTagged('todo.status.actions');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
