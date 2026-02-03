<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function userIndex()
    {
        $logs = ActivityLog::where('user_id', Auth::id())->orderByDesc('id')->get();
        return view('logs.user.index', compact('logs'));
    }

    public function adminIndex()
    {
        $logs = ActivityLog::with('user')->orderByDesc('id')->get();
        return view('logs.admin.index', compact('logs'));
    }
}
