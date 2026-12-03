<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\PlacementApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\AuditLog;

class PlacementApplicationController extends Controller
{
    /**
     * Display applications for the company's opportunities.
     */
    public function index()
    {
        $companyProfile = auth()->user()->companyProfile;

        abort_unless(
            $companyProfile &&
            $companyProfile->verification_status === 'approved',
            403,
            'Your company account is not approved.'
        );

        $applications = PlacementApplication::with([
            'student.user',
            'opportunity',
            'cvDocument',
        ])
            ->whereHas('opportunity', function ($query) use ($companyProfile) {
                $query->where(
                    'company_profile_id',
                    $companyProfile->id
                );
            })
            ->latest()
            ->paginate(15);

        return view('company.applications.index', compact('applications'));
    }

    /**
     * Display a specific application.
     */
    public function show(PlacementApplication $application)
    {
        $companyProfile = auth()->user()->companyProfile;

        abort_unless(
            $companyProfile &&
            $companyProfile->verification_status === 'approved',
            403
        );

        abort_unless(
            $application->opportunity->company_profile_id === $companyProfile->id,
            403
        );

        $application->load([
            'student.user',
            'opportunity',
            'cvDocument',
        ]);

        return view('company.applications.show', compact('application'));
    }

/**
 * Download an applicant's CV securely.
 */
public function downloadCv(PlacementApplication $application)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless(
        $companyProfile &&
        $companyProfile->verification_status === 'approved',
        403,
        'Your company account is not approved.'
    );

    $application->loadMissing([
        'opportunity',
        'cvDocument',
    ]);

    // Ensure the application belongs to this company.
    abort_unless(
        $application->opportunity->company_profile_id === $companyProfile->id,
        404
    );

    // Ensure a CV was attached to this application.
    $cvDocument = $application->cvDocument;

    abort_unless(
        $cvDocument &&
        $cvDocument->student_profile_id === $application->student_profile_id,
        404,
        'CV document not found.'
    );

    // Confirm the private file exists.
    abort_unless(
        Storage::disk('private')->exists($cvDocument->file_path),
        404,
        'CV file not found.'
    );

    return Storage::disk('private')->download(
        $cvDocument->file_path,
        $cvDocument->original_filename
    );
}

   
/**
 * Update an application's review status and feedback.
 */

public function update(Request $request, PlacementApplication $application)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless(
        $companyProfile &&
        $companyProfile->verification_status === 'approved',
        403
    );

    abort_unless(
        $application->opportunity->company_profile_id === $companyProfile->id,
        403
    );

    $validated = $request->validate([
        'status' => [
            'required',
            Rule::in([
                'under_review',
                'shortlisted',
                'interview',
                'offered',
                'accepted',
                'rejected',
            ]),
        ],
        'review_notes' => ['nullable', 'string', 'max:5000'],
        'company_feedback' => ['nullable', 'string', 'max:5000'],
    ]);

    $oldValues = [
        'status' => $application->status,
        'review_notes' => $application->review_notes,
        'company_feedback' => $application->company_feedback,
    ];

    $application->update([
        'status' => $validated['status'],
        'review_notes' => $validated['review_notes'] ?? null,
        'company_feedback' => $validated['company_feedback'] ?? null,
        'reviewed_by' => auth()->id(),
        'reviewed_at' => now(),
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'placement_application_reviewed',
        'auditable_type' => PlacementApplication::class,
        'auditable_id' => $application->id,
        'description' => 'Reviewed application for: '
            . $application->opportunity->title
            . ' (Status: ' . $oldValues['status']
            . ' to ' . $application->status . ')',
        'old_values' => $oldValues,
        'new_values' => [
            'status' => $application->status,
            'review_notes' => $application->review_notes,
            'company_feedback' => $application->company_feedback,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->back()
        ->with('success', 'Application review updated successfully.');
}


}