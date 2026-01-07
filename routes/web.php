<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('api/activity-logs', function(){
    return \Spatie\ActivityLog\Models\Activity::latest()->take()->get();
})

require __DIR__.'/auth.php';
