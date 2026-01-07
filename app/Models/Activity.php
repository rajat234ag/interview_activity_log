<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\ActivityLog\Traits\LogsActivity;
use Spatie\ActivityLog\LogOptions;

class Activity extends Model
{
    use LogsActivity;

    protected $fillable = ['log_name','description', 'subject_type','event', 'subject_id',  'causer_type', 'causer_id', 'properties', 'batch_uuid'];

    public function getAtivityLogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['log_name', 'description'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn($event) => "Post {$event}");
    }
}
