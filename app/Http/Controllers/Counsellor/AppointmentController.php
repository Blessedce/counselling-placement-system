<?php

namespace App\Http\Controllers\Counsellor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\AuditLog;

class AppointmentController extends Controller
{
    public function index()
    {
        $counsellorProfile = auth()->user()->counsellorProfile;

        abort_unless($counsellorProfile, 403, 'Counsellor profile not found.');

        $appointments = Appointment::with('student.user')
            ->where('counsellor_profile_id', $counsellorProfile->id)
            ->latest('scheduled_at')
            ->paginate(15);

        return view('counsellor.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        $counsellorProfile = auth()->user()->counsellorProfile;

        abort_unless($counsellorProfile, 403, 'Counsellor profile not found.');

        abort_unless(
            $appointment->counsellor_profile_id === $counsellorProfile->id,
            404
        );

        $appointment->load('student.user');

        return view('counsellor.appointments.show', compact('appointment'));
    }
    
 public function respond(Request $request, Appointment $appointment)
{
    $counsellorProfile = auth()->user()->counsellorProfile;

    abort_unless($counsellorProfile, 403, 'Counsellor profile not found.');

    abort_unless(
        $appointment->counsellor_profile_id === $counsellorProfile->id,
        404
    );

    abort_unless(
        $appointment->status === 'pending',
        422,
        'This appointment has already been processed.'
    );

    $validated = $request->validate([
        'decision' => ['required', 'in:approved,declined'],
        'response_message' => ['nullable', 'string', 'max:5000'],
    ]);

    if (
        $validated['decision'] === 'declined' &&
        blank($validated['response_message'] ?? null)
    ) {
        return back()->withErrors([
            'response_message' => 'Please provide a reason for declining this appointment.',
        ])->withInput();
    }

    $oldStatus = $appointment->status;

    $appointment->update([
        'status' => $validated['decision'],
        'response_message' => $validated['response_message'] ?? null,
        'responded_at' => now(),
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'appointment_' . $validated['decision'],
        'auditable_type' => Appointment::class,
        'auditable_id' => $appointment->id,
        'description' => 'Counsellor ' . auth()->user()->name
            . ' ' . $validated['decision'] . ' a counselling appointment.',
        'old_values' => [
            'status' => $oldStatus,
        ],
        'new_values' => [
            'status' => $appointment->status,
            'response_message' => $appointment->response_message,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('counsellor.appointments.show', $appointment)
        ->with('success', 'Appointment response submitted successfully.');
}

public function updateOutcome(Request $request, Appointment $appointment)
{
    $counsellorProfile = auth()->user()->counsellorProfile;

    abort_unless($counsellorProfile, 403, 'Counsellor profile not found.');

    abort_unless(
        $appointment->counsellor_profile_id === $counsellorProfile->id,
        404
    );

    abort_unless(
        $appointment->status === 'approved',
        422,
        'Only approved appointments can be marked as completed or no-show.'
    );

    $validated = $request->validate([
        'outcome' => ['required', 'in:completed,no_show'],
        'counsellor_notes' => ['nullable', 'string', 'max:5000'],
    ]);

    $oldStatus = $appointment->status;

    $appointment->update([
        'status' => $validated['outcome'],
        'counsellor_notes' => $validated['counsellor_notes'] ?? $appointment->counsellor_notes,
        'completed_at' => now(),
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'appointment_' . $validated['outcome'],
        'auditable_type' => Appointment::class,
        'auditable_id' => $appointment->id,
        'description' => 'Counsellor ' . auth()->user()->name
            . ' recorded an appointment outcome: ' . $validated['outcome'] . '.',
        'old_values' => [
            'status' => $oldStatus,
        ],
        'new_values' => [
            'status' => $appointment->status,
            'counsellor_notes' => $appointment->counsellor_notes,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('counsellor.appointments.show', $appointment)
        ->with('success', 'Appointment outcome recorded successfully.');
}
}
