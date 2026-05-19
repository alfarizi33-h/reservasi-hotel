<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Housekeeping;
use App\Models\Notification;
use App\Models\Promotion;
use App\Models\Room;
use App\Models\User;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityLogController extends Controller
{
    use LogsActivity;

    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->paginate(20);
        $users = User::karyawan()->get();

        return view('karyawan.activity-logs.index', compact('logs', 'users'));
    }
}
