<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\LeaveRequestApproved;
use App\Mail\LeaveRequestRejected;
use App\Models\LeaveRequest;
use App\Models\LeaveTypeLimit;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LeaveManageController extends Controller
{
    public function index(Request $request): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        $leaveTypesConfig = config('leave.types');
        $allowedLeaveTypes = implode(',', array_keys($leaveTypesConfig));

        $validated = $request->validate([
            'leave_type' => $allowedLeaveTypes ? 'nullable|string|in:'.$allowedLeaveTypes : 'nullable|string',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'employee' => 'nullable|string|max:255',
        ]);

        $pendingQuery = LeaveRequest::where('status', 'Pending')
            ->with('employee.user');
        $otherQuery = LeaveRequest::where('status','!=', 'Pending')
            ->with('employee.user');
        $statsQuery = LeaveRequest::query();

        $this->applyLeaveFilters($pendingQuery, $validated);
        $this->applyLeaveFilters($otherQuery, $validated);
        $this->applyLeaveFilters($statsQuery, $validated);

        $pendingLeaveRequests = $pendingQuery
            ->latest()
            ->paginate(5)
            ->withQueryString();
        $otherLeaveRequests = $otherQuery
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $leaveRequests = (clone $statsQuery)->get();
        $leaveTypeLimits = LeaveTypeLimit::all()->keyBy('leave_type');

        $usageByEmployee = (clone $statsQuery)
            ->selectRaw('employee_id, COUNT(*) as request_count, SUM(DATEDIFF(leave_to, leave_from) + 1) as total_days')
            ->groupBy('employee_id')
            ->with('employee.user')
            ->orderByDesc('total_days')
            ->take(10)
            ->get();

        $leaveTypeBreakdownRaw = (clone $statsQuery)
            ->selectRaw('leave_type, COUNT(*) as total_requests, SUM(DATEDIFF(leave_to, leave_from) + 1) as total_days')
            ->groupBy('leave_type')
            ->orderByDesc('total_requests')
            ->get();
        $maxRequests = max(1, $leaveTypeBreakdownRaw->max('total_requests') ?? 0);
        $leaveTypeBreakdown = $leaveTypeBreakdownRaw->map(function ($stat) use ($leaveTypesConfig, $maxRequests) {
            $stat->label = data_get($leaveTypesConfig, $stat->leave_type.'.label', $stat->leave_type);
            $stat->width_percent = $maxRequests > 0
                ? round(($stat->total_requests / $maxRequests) * 100)
                : 0;
            return $stat;
        });

        return view('admin.manageLeave', [
            'pendingLeaveRequests' => $pendingLeaveRequests,
            'otherLeaveRequests' => $otherLeaveRequests,
            'leaveRequests' => $leaveRequests,
            'filters' => $validated,
            'usageByEmployee' => $usageByEmployee,
            'leaveTypeBreakdown' => $leaveTypeBreakdown,
            'leaveTypeLimits' => $leaveTypeLimits,
        ]);
    }

    public function approveLeave(Request $request): RedirectResponse
    {
        $leaveRequest = LeaveRequest::findOrFail($request->id);
        $leaveRequest->status = 'Approved';
        $leaveRequest->save();
        $duration = Carbon::parse($leaveRequest->leave_from)->diffInDays(Carbon::parse($leaveRequest->leave_to)) + 1;

        $employee = $leaveRequest->employee;
        $maxLeaveDays = (int) config('leave.max_total_days', 56);
        if (($employee->total_leave + $duration) > $maxLeaveDays) {
            return redirect()
                ->back()
                ->with('error', __('Працівник перевищить максимально дозволені :max днів відпустки. Скоротіть тривалість або відхиліть запит.', [
                    'max' => $maxLeaveDays,
                ]));
        }

        $typeLimit = $this->getLeaveTypeLimitValue($leaveRequest->leave_type);
        if ($typeLimit !== null) {
            $plannedTypeDays = $employee->leaveRequests()
                ->where('leave_type', $leaveRequest->leave_type)
                ->whereIn('status', ['Pending', 'Approved'])
                ->where('id', '!=', $leaveRequest->id)
                ->sum(function ($request) {
                    return Carbon::parse($request->leave_from)->diffInDays(Carbon::parse($request->leave_to)) + 1;
                });

            if ($plannedTypeDays + $duration > $typeLimit) {
                return redirect()
                    ->back()
                    ->with('error', __('Цей запит перевищить ліміт у :max днів для типу ":type".', [
                        'max' => $typeLimit,
                        'type' => data_get(config('leave.types'), $leaveRequest->leave_type.'.label', $leaveRequest->leave_type),
                    ]));
            }
        }

        $leaveTypes = config('leave.types');
        $typeConfig = data_get($leaveTypes, $leaveRequest->leave_type, []);
        $trackColumn = data_get($typeConfig, 'track_column');
        $leaveTypeLabel = data_get($typeConfig, 'label', $leaveRequest->leave_type);

        if ($trackColumn && isset($employee->{$trackColumn})) {
            $employee->{$trackColumn} += $duration;
        }
        $employee->total_leave += $duration;
        $employee->save();

        $mailData = [
            'employee_name' => $employee->user->name,
            'leave_from' => $leaveRequest->leave_from,
            'leave_to' => $leaveRequest->leave_to,
            'leave_type' => $leaveTypeLabel,
            'reason' => $leaveRequest->reason,
        ];

        mail::to($employee->user->email)->send(new LeaveRequestApproved($mailData));

        return redirect()->back()->with('success', 'Leave request approved successfully');
    }

    public function rejectLeave(Request $request): RedirectResponse
    {
        $leaveRequest = LeaveRequest::find($request->id);
        $leaveRequest->status = 'Rejected';
        $leaveRequest->save();

        $employee = $leaveRequest->employee;
        $leaveTypes = config('leave.types');
        $leaveTypeLabel = data_get($leaveTypes, $leaveRequest->leave_type.'.label', $leaveRequest->leave_type);
        $mailData = [
            'employee_name' => $employee->user->name,
            'leave_from' => $leaveRequest->leave_from,
            'leave_to' => $leaveRequest->leave_to,
            'leave_type' => $leaveTypeLabel,
            'reason' => $leaveRequest->reason,
        ];

        mail::to($employee->user->email)->send(new LeaveRequestRejected($mailData));

        return redirect()->back()->with('success', 'Leave request rejected successfully');
    }

    public function updateLeaveTypeLimits(Request $request): RedirectResponse
    {
        $leaveTypes = config('leave.types');
        $validated = $request->validate([
            'limits' => 'required|array',
            'limits.*' => 'nullable|integer|min:0',
        ]);

        foreach ($leaveTypes as $key => $type) {
            $limitValue = $validated['limits'][$key] ?? null;

            LeaveTypeLimit::updateOrCreate(
                ['leave_type' => $key],
                ['max_days' => $limitValue]
            );
        }

        return redirect()->route('admin.manage-leave')->with('success', __('Ліміти відпусток оновлено.'));
    }

    private function getLeaveTypeLimitValue(string $leaveType): ?int
    {
        return LeaveTypeLimit::where('leave_type', $leaveType)->value('max_days');
    }

    /**
     * Apply optional leave filters to the provided query.
     */
    private function applyLeaveFilters(Builder $query, array $filters): Builder
    {
        if (!empty($filters['leave_type'])) {
            $query->where('leave_type', $filters['leave_type']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('leave_from', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('leave_to', '<=', $filters['date_to']);
        }

        if (!empty($filters['employee'])) {
            $query->whereHas('employee.user', function (Builder $subQuery) use ($filters) {
                $subQuery->where('name', 'like', '%'.$filters['employee'].'%');
            });
        }

        return $query;
    }
}
