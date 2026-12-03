<?php

namespace App\Http\Controllers\Counsellor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $counsellorProfile = auth()->user()->counsellorProfile;

        abort_unless($counsellorProfile, 403, 'Counsellor profile not found.');

        $appointments = Appointment::where(
            'counsellor_profile_id',
            $counsellorProfile->id
        );

        $totalAppointments = (clone $appointments)->count();

        $pendingAppointments = (clone $appointments)
            ->where('status', 'pending')
            ->count();

        $approvedAppointments = (clone $appointments)
            ->where('status', 'approved')
            ->count();

        $completedAppointments = (clone $appointments)
            ->where('status', 'completed')
            ->count();

        return view('counsellor.dashboard', compact(
            'totalAppointments',
            'pendingAppointments',
            'approvedAppointments',
            'completedAppointments'
        ));
    }

    public function calendarEvents(Request $request)
    {
        $counsellorProfile = auth()->user()->counsellorProfile;

        abort_unless($counsellorProfile, 403, 'Counsellor profile not found.');

        $appointments = Appointment::with('student.user')
            ->where('counsellor_profile_id', $counsellorProfile->id)
            ->where('status', 'approved')
            ->when($request->filled('start'), function ($query) use ($request) {
                $query->where('scheduled_at', '>=', $request->start);
            })
            ->when($request->filled('end'), function ($query) use ($request) {
                $query->where('scheduled_at', '<', $request->end);
            })
            ->get();

        $events = $appointments->map(function ($appointment) {
            return [
                'id' => $appointment->id,
                'title' => $appointment->student->user->name,
                'start' => $appointment->scheduled_at->toIso8601String(),
                'end' => $appointment->scheduled_at
                    ->copy()
                    ->addMinutes($appointment->duration_minutes)
                    ->toIso8601String(),
                'extendedProps' => [
                    'meeting_type' => $appointment->meeting_type,
                    'duration' => $appointment->duration_minutes,
                    'student_message' => $appointment->student_message,
                    'status' => $appointment->status,
                ],
            ];
        });

        return response()->json($events);
    }
}
