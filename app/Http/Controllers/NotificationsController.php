<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    public function userIndex()
    {
        $notifications = Auth::user()->notifications()->orderByDesc('created_at')->get();
        return view('notifications.user.index', compact('notifications'));
    }

    public function adminIndex()
    {
        $notifications = Auth::user()->notifications()->orderByDesc('created_at')->get();
        return view('notifications.admin.index', compact('notifications'));
    }
}
