<?php

namespace App\Observers;

use App\Enums\DealEventType;
use App\Models\Task;

class TaskObserver
{
    public function updated(Task $task): void
    {
        if ($task->deal_id === null || ! $task->wasChanged('completed_at') || $task->completed_at === null) {
            return;
        }

        $task->deal?->events()->create([
            'user_id' => auth()->id(),
            'type' => DealEventType::TaskCompleted,
            'data' => ['text' => $task->title],
        ]);
    }
}
