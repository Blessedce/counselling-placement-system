<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CounsellorProfile;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\AuditLog;


class AppointmentController extends Controller
{
    public function index()
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403, 'Student profile not found.');

        $appointments = $studentProfile->appointments()
            ->with('counsellor.user')
            ->latest('scheduled_at')
            ->paginate(10);

        return view('student.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $counsellors = CounsellorProfile::with('user')
            ->where('approval_status', 'approved')
            ->get();

        return view('student.appointments.create', compact('counsellors'));
    }

    public function reschedule(Appointment $appointment)
{
    $studentProfile = auth()->user()->studentProfile;

    abort_unless($studentProfile, 403, 'Student profile not found.');

    abort_unless(
        $appointment->student_profile_id === $studentProfile->id,
        404
    );

    abort_unless(
        $appointment->status === 'declined',
        403,
        'Only declined appointments can be rescheduled.'
    );

    $counsellors = CounsellorProfile::with('user')
        ->where('approval_status', 'approved')
        ->get();

    return view('student.appointments.create', compact(
        'counsellors',
        'appointment'
    ));
}

public function storeReschedule(Request $request, Appointment $appointment)
{
    $studentProfile = auth()->user()->studentProfile;

    abort_unless($studentProfile, 403, 'Student profile not found.');

    abort_unless(
        $appointment->student_profile_id === $studentProfile->id,
        404
    );

    abort_unless(
        $appointment->status === 'declined',
        403,
        'Only declined appointments can be rescheduled.'
    );

    $validated = $request->validate([
        'counsellor_profile_id' => [
            'required',
            'integer',
            Rule::exists('counsellor_profiles', 'id')
                ->where('approval_status', 'approved'),
        ],
        'scheduled_at' => ['required', 'date', 'after:now'],
        'meeting_type' => ['required', 'in:in_person,online'],
        'student_message' => ['nullable', 'string', 'max:5000'],
    ]);

    $startTime = \Carbon\Carbon::parse($validated['scheduled_at']);
    $endTime = $startTime->copy()->addMinutes(30);

    $hasConflict = Appointment::where(
        'counsellor_profile_id',
        $validated['counsellor_profile_id']
    )
        ->whereIn('status', ['pending', 'approved'])
        ->where('scheduled_at', '<', $endTime)
        ->whereRaw(
            'DATE_ADD(scheduled_at, INTERVAL duration_minutes MINUTE) > ?',
            [$startTime]
        )
        ->exists();

    if ($hasConflict) {
        return back()
            ->withErrors([
                'scheduled_at' => 'This counsellor already has an appointment during that time. Please choose another time.',
            ])
            ->withInput();
    }

    $newAppointment = Appointment::create([
        'student_profile_id' => $studentProfile->id,
        'counsellor_profile_id' => $validated['counsellor_profile_id'],
        'scheduled_at' => $validated['scheduled_at'],
        'duration_minutes' => 30,
        'meeting_type' => $validated['meeting_type'],
        'student_message' => $validated['student_message'] ?? null,
        'status' => 'pending',
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'appointment_rescheduled',
        'auditable_type' => Appointment::class,
        'auditable_id' => $newAppointment->id,
        'description' => 'Student ' . auth()->user()->name
            . ' submitted a rescheduled counselling appointment request.',
        'old_values' => [
            'previous_appointment_id' => $appointment->id,
            'previous_status' => $appointment->status,
        ],
        'new_values' => [
            'appointment_id' => $newAppointment->id,
            'counsellor_profile_id' => $newAppointment->counsellor_profile_id,
            'scheduled_at' => $newAppointment->scheduled_at->toDateTimeString(),
            'meeting_type' => $newAppointment->meeting_type,
            'status' => $newAppointment->status,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('student.appointments.index')
        ->with('success', 'Your rescheduled appointment request has been submitted successfully.');
}

    public function store(Request $request)
{
    $studentProfile = auth()->user()->studentProfile;

    abort_unless($studentProfile, 403, 'Student profile not found.');

    $validated = $request->validate([
        'counsellor_profile_id' => [
            'required',
            'integer',
            Rule::exists('counsellor_profiles', 'id')
                ->where('approval_status', 'approved'),
        ],
        'scheduled_at' => ['required', 'date', 'after:now'],
        'meeting_type' => ['required', 'in:in_person,online'],
        'student_message' => ['nullable', 'string', 'max:5000'],
    ]);

    $startTime = \Carbon\Carbon::parse($validated['scheduled_at']);
    $endTime = $startTime->copy()->addMinutes(30);

    $hasConflict = Appointment::where(
        'counsellor_profile_id',
        $validated['counsellor_profile_id']
    )
        ->whereIn('status', ['pending', 'approved'])
        ->where('scheduled_at', '<', $endTime)
        ->whereRaw(
            'DATE_ADD(scheduled_at, INTERVAL duration_minutes MINUTE) > ?',
            [$startTime]
        )
        ->exists();

    if ($hasConflict) {
        return back()
            ->withErrors([
                'scheduled_at' => 'This counsellor already has an appointment during that time. Please choose another time.',
            ])
            ->withInput();
    }

    $appointment = Appointment::create([
        'student_profile_id' => $studentProfile->id,
        'counsellor_profile_id' => $validated['counsellor_profile_id'],
        'scheduled_at' => $validated['scheduled_at'],
        'duration_minutes' => 30,
        'meeting_type' => $validated['meeting_type'],
        'student_message' => $validated['student_message'] ?? null,
        'status' => 'pending',
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'appointment_requested',
        'auditable_type' => Appointment::class,
        'auditable_id' => $appointment->id,
        'description' => 'Student ' . auth()->user()->name
            . ' requested a counselling appointment.',
        'new_values' => [
            'counsellor_profile_id' => $appointment->counsellor_profile_id,
            'scheduled_at' => $appointment->scheduled_at->toDateTimeString(),
            'meeting_type' => $appointment->meeting_type,
            'status' => $appointment->status,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('student.appointments.index')
        ->with('success', 'Your counselling appointment request has been submitted successfully.');
}

public function cancel(Request $request, Appointment $appointment)
{
    $studentProfile = auth()->user()->studentProfile;

    abort_unless($studentProfile, 403, 'Student profile not found.');

    abort_unless(
        $appointment->student_profile_id === $studentProfile->id,
        404
    );

    abort_unless(
        in_array($appointment->status, ['pending', 'approved']),
        403,
        'This appointment cannot be cancelled.'
    );

    $oldStatus = $appointment->status;

    $appointment->update([
        'status' => 'cancelled',
        'cancelled_at' => now(),
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'appointment_cancelled',
        'auditable_type' => Appointment::class,
        'auditable_id' => $appointment->id,
        'description' => 'Student ' . auth()->user()->name
            . ' cancelled a counselling appointment.',
        'old_values' => [
            'status' => $oldStatus,
        ],
        'new_values' => [
            'status' => $appointment->status,
            'cancelled_at' => $appointment->cancelled_at->toDateTimeString(),
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('student.appointments.index')
        ->with('success', 'Your counselling appointment has been cancelled successfully.');
}
}