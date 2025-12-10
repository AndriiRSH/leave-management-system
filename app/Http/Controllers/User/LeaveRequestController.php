<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\LeaveRequestSubmission;
use App\Models\Employee;
use App\Models\LeaveTypeLimit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LeaveRequestController extends Controller
{

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.leave-request.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'leave_from' => 'required|date',
            'leave_to' => 'required|date|after_or_equal:leave_from',
            'leave_type' => 'required|string',
        ], [
            'leave_to.after_or_equal' => 'The "Leave To" date must be after or equal to the "Leave From" date.',
        ]);
        $employee = $request->user()->employee;
        $maxLeaveDays = (int) config('leave.max_total_days', 56);
        $newDuration = $this->calculateLeaveDuration($request->leave_from, $request->leave_to);
        $existingPlannedDays = $this->calculatePlannedLeaveDays($employee);

        if ($existingPlannedDays + $newDuration > $maxLeaveDays) {
            $remaining = max(0, $maxLeaveDays - $existingPlannedDays);

            return back()
                ->withInput()
                ->withErrors([
                    'leave_limit' => __('Ви перевищили доступний ліміт у :max днів відпустки. Доступно для планування: :remaining днів.', [
                        'max' => $maxLeaveDays,
                        'remaining' => $remaining,
                    ]),
                ]);
        }

        $leaveTypeLimit = $this->getLeaveTypeLimit($request->leave_type);
        if ($leaveTypeLimit !== null) {
            $typeSpecificDays = $this->calculatePlannedLeaveDays($employee, null, $request->leave_type);
            if ($typeSpecificDays + $newDuration > $leaveTypeLimit) {
                $remaining = max(0, $leaveTypeLimit - $typeSpecificDays);

                return back()
                    ->withInput()
                    ->withErrors([
                        'leave_limit' => __('Доступний ліміт для ":type" становить :max днів. Залишилось днів: :remaining.', [
                            'type' => $this->getLeaveTypeLabel($request->leave_type),
                            'max' => $leaveTypeLimit,
                            'remaining' => $remaining,
                        ]),
                    ]);
            }
        }

        $payload = $request->only(['leave_type', 'leave_from', 'leave_to', 'reason']);
        $employee->leaveRequests()->create($payload);

        $leaveTypes = config('leave.types');
        $leaveTypeLabel = data_get($leaveTypes, $request->leave_type.'.label', $request->leave_type);

        $mailData = [
            'employee_name' => $employee->user->name,
            'leave_from' => $request->leave_from,
            'leave_to' => $request->leave_to,
            'leave_type' => $leaveTypeLabel,
            'reason' => $request->reason,
        ];

        mail::to($employee->user->email)->send(new LeaveRequestSubmission($mailData));

        return redirect()->route('dashboard')->with('success', 'Leave request submitted successfully.');
    }

    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $leaveRequest = auth()->user()->employee->leaveRequests()->findOrFail($id);
        return view('user.leave-request.edit', compact('leaveRequest', 'leaveRequest'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $leaveRequest = auth()->user()->employee->leaveRequests()->findOrFail($id);
        $request->validate([
            'leave_from' => 'required|date',
            'leave_to' => 'required|date|after_or_equal:leave_from',
            'leave_type' => 'required|string',
        ], [
            'leave_to.after_or_equal' => 'The "Leave To" date must be after or equal to the "Leave From" date.',
        ]);
        $employee = $request->user()->employee;
        $maxLeaveDays = (int) config('leave.max_total_days', 56);
        $newDuration = $this->calculateLeaveDuration($request->leave_from, $request->leave_to);
        $existingPlannedDays = $this->calculatePlannedLeaveDays($employee, $leaveRequest->id);

        if ($existingPlannedDays + $newDuration > $maxLeaveDays) {
            $remaining = max(0, $maxLeaveDays - $existingPlannedDays);

            return back()
                ->withInput()
                ->withErrors([
                    'leave_limit' => __('Ви перевищили доступний ліміт у :max днів відпустки. Доступно для планування: :remaining днів.', [
                        'max' => $maxLeaveDays,
                        'remaining' => $remaining,
                    ]),
                ]);
        }

        $leaveTypeLimit = $this->getLeaveTypeLimit($request->leave_type);
        if ($leaveTypeLimit !== null) {
            $typeSpecificDays = $this->calculatePlannedLeaveDays($employee, $leaveRequest->id, $request->leave_type);
            if ($typeSpecificDays + $newDuration > $leaveTypeLimit) {
                $remaining = max(0, $leaveTypeLimit - $typeSpecificDays);

                return back()
                    ->withInput()
                    ->withErrors([
                        'leave_limit' => __('Доступний ліміт для ":type" становить :max днів. Залишилось днів: :remaining.', [
                            'type' => $this->getLeaveTypeLabel($request->leave_type),
                            'max' => $leaveTypeLimit,
                            'remaining' => $remaining,
                        ]),
                    ]);
            }
        }

        $payload = $request->only(['leave_type', 'leave_from', 'leave_to', 'reason']);
        $leaveRequest->update($payload);

        return redirect()->route('dashboard')->with('success', 'Leave request updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): \Illuminate\Http\RedirectResponse
    {
        $leaveRequest = auth()->user()->employee->leaveRequests()->findOrFail($id);
        $leaveRequest->delete();

        return redirect()->route('dashboard')->with('Success', 'Leave request deleted successfully.');
    }

    /**
     * Calculate the number of days between two dates (inclusive).
     */
    private function calculateLeaveDuration(string $from, string $to): int
    {
        return Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1;
    }

    /**
     * Calculate planned leave days (pending + approved) for an employee.
     */
    private function calculatePlannedLeaveDays(Employee $employee, ?int $excludeId = null, ?string $leaveType = null): int
    {
        return $employee->leaveRequests()
            ->whereIn('status', ['Pending', 'Approved'])
            ->when($excludeId, fn($query) => $query->where('id', '!=', $excludeId))
            ->when($leaveType, fn($query) => $query->where('leave_type', $leaveType))
            ->get()
            ->sum(function ($leaveRequest) {
                return $this->calculateLeaveDuration($leaveRequest->leave_from, $leaveRequest->leave_to);
            });
    }

    private function getLeaveTypeLimit(string $leaveType): ?int
    {
        return LeaveTypeLimit::where('leave_type', $leaveType)->value('max_days');
    }

    private function getLeaveTypeLabel(string $leaveType): string
    {
        return data_get(config('leave.types'), $leaveType.'.label', $leaveType);
    }
}
