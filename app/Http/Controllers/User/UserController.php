<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveTypeLimit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $employee = Employee::where('user_id', $userId)->first();
        $user = User::findOrFail($userId);
        $leaveRequests = null;
        $leaveTypeStats = collect();

        if ($user->employee) {
            $leaveRequests = $user->employee->leaveRequests()->latest()->paginate(5);

            $leaveTypes = config('leave.types');
            $limits = LeaveTypeLimit::all()->keyBy('leave_type');
            $plannedByType = $user->employee->leaveRequests()
                ->whereIn('status', ['Pending', 'Approved'])
                ->get()
                ->groupBy('leave_type');

            foreach ($leaveTypes as $key => $type) {
                $requests = $plannedByType->get($key, collect());
                $used = $requests->sum(function ($request) {
                    return Carbon::parse($request->leave_from)->diffInDays(Carbon::parse($request->leave_to)) + 1;
                });
                $limit = optional($limits->get($key))->max_days;
                $remaining = $limit !== null ? max(0, $limit - $used) : null;

                $leaveTypeStats->push([
                    'key' => $key,
                    'label' => $type['label'],
                    'limit' => $limit,
                    'used' => $used,
                    'remaining' => $remaining,
                ]);
            }
        }

        return view('user.dashboard', [
            'employee' => $employee,
            'leaveRequests' => $leaveRequests,
            'leaveTypeStats' => $leaveTypeStats,
        ]);
    }
}
