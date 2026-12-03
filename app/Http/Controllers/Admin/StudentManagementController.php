<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use App\Models\AuditLog;


class StudentManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = StudentProfile::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_number', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', compact(
            'students',
            'search'
        ));
    }

    public function show(StudentProfile $student)
{
    $student->load([
        'user',
        'placementApplications.opportunity.company',
        'appointments.counsellor.user',
    ]);

    return view('admin.students.show', compact('student'));
}

public function updateStatus(Request $request, StudentProfile $student)
{
    $validated = $request->validate([
        'is_active' => ['required', 'boolean'],
    ]);

    $oldStatus = $student->user->is_active;

    $newStatus = (bool) $validated['is_active'];

    $student->user->is_active = $newStatus;
    $student->user->save();

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => $newStatus ? 'student_activated' : 'student_deactivated',
        'auditable_type' => StudentProfile::class,
        'auditable_id' => $student->id,
        'description' => ($newStatus ? 'Activated' : 'Deactivated')
            . ' student account: ' . $student->user->name,
        'old_values' => ['is_active' => $oldStatus],
        'new_values' => ['is_active' => $newStatus],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('admin.students.index')
        ->with('success', 'Student account status updated successfully.');
}
}