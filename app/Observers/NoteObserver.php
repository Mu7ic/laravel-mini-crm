<?php

namespace App\Observers;

use App\Enums\DealEventType;
use App\Models\Note;
use Illuminate\Support\Str;

class NoteObserver
{
    public function created(Note $note): void
    {
        $note->deal?->events()->create([
            'user_id' => $note->author_id,
            'type' => DealEventType::NoteAdded,
            'data' => ['text' => Str::limit($note->body, 120)],
        ]);
    }
}
