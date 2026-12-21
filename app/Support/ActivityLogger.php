<?php

namespace App\Support;

use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log($type, $description, $subject = null, $actor = null)
    {
        $actor = $actor ?: Auth::user();

        return Activity::create([
            'actor_user_id' => $actor ? $actor->id : null,
            'actor_name' => $actor ? $actor->name : null,
            'activity_type' => $type,
            'description' => $description,
            'subject_type' => is_object($subject) ? get_class($subject) : null,
            'subject_id' => is_object($subject) && isset($subject->id) ? $subject->id : null,
        ]);
    }
}
