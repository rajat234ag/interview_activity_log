<?php

namespace App\Http\Controllers;

use Spatie\ActivityLog\Models\Activity;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityLogsController extends Controller
{
    public function index($value='')
    {
        $logs = Activity::with('causer')->latest()->get();
        return view('activity.index', compact('logs')); 
    }
}
