<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('id', $id)->where('user_id', $request->user()->id)->first();
        if (!$notification) {
            abort(403, 'Unauthorized or Notification not found');
        }

        $notification->isNew = 0;
        $notification->save();

        return back();
    }
}
