<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PlacementApplication;
use App\Models\AuditLog;

class MyApplicationController extends Controller
{
    /**
     * Display applications belonging to the logged-in student.
     */
    public function index()
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403, 'Student profile not found.');

        $applications = PlacementApplication::with([
            'opportunity.company',
            'cvDocument',
        ])
            ->where('student_profile_id', $studentProfile->id)
            ->latest()
            ->paginate(10);

        return view(
            'student.applications.index',
            compact('applications')
        );
    }

    /**
     * Display a specific application belonging to the student.
     */
    public function show(PlacementApplication $application)
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403, 'Student profile not found.');

        abort_unless(
            $application->student_profile_id === $studentProfile->id,
            404
        );

        $application->load([
            'opportunity.company',
            'cvDocument',
        ]);

        return view('student.applications.show', compact('application'));
    }


    /**
     * Allow a student to withdraw their own application.
     */
   
public function withdraw(Request $request, PlacementApplication $application)
{
    $studentProfile = auth()->user()->studentProfile;

    abort_unless($studentProfile, 403, 'Student profile not found.');

    abort_unless(
        $application->student_profile_id === $studentProfile->id,
        404
    );

    if (in_array($application->status, ['accepted', 'rejected', 'withdrawn'])) {
        return back()->with(
            'error',
            'This application can no longer be withdrawn.'
        );
    }

    $oldStatus = $application->status;

    $application->update([
        'status' => 'withdrawn',
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'placement_application_withdrawn',
        'auditable_type' => PlacementApplication::class,
        'auditable_id' => $application->id,
        'description' => 'Withdrew application for: '
            . $application->opportunity->title,
        'old_values' => [
            'status' => $oldStatus,
        ],
        'new_values' => [
            'status' => 'withdrawn',
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('student.applications.show', $application)
        ->with('success', 'Your application has been withdrawn successfully.');
}


}
