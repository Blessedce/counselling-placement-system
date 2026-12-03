<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PlacementOpportunity;
use App\Models\PlacementApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\AuditLog;

class PlacementApplicationController extends Controller
{
    /**
     * Display the application form.
     */
    public function create(PlacementOpportunity $opportunity)
    {
        $this->ensureOpportunityIsAvailable($opportunity);

        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403, 'Student profile not found.');

        $alreadyApplied = PlacementApplication::where(
            'placement_opportunity_id',
            $opportunity->id
        )
            ->where('student_profile_id', $studentProfile->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('student.opportunities.show', $opportunity)
                ->with('error', 'You have already applied for this opportunity.');
        }

        $cvDocuments = $studentProfile->cvDocuments()
            ->where('is_current', true)
            ->where('status', 'current')
            ->latest('uploaded_at')
            ->get();

        return view(
            'student.applications.create',
            compact('opportunity', 'cvDocuments')
        );
    }

    /**
     * Submit a placement application.
     */
    public function store(Request $request, PlacementOpportunity $opportunity)
    {
        $this->ensureOpportunityIsAvailable($opportunity);

        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403, 'Student profile not found.');

        $validated = $request->validate([
            'cv_document_id' => [
                'required',
                'integer',
                Rule::exists('cv_documents', 'id')->where(
                    fn ($query) => $query
                        ->where('student_profile_id', $studentProfile->id)
                        ->where('is_current', true)
                        ->where('status', 'current')
                ),
            ],
            'cover_letter' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ]);

        $alreadyApplied = PlacementApplication::where(
            'placement_opportunity_id',
            $opportunity->id
        )
            ->where('student_profile_id', $studentProfile->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('student.opportunities.show', $opportunity)
                ->with('error', 'You have already applied for this opportunity.');
        }

      $application = PlacementApplication::create([
    'placement_opportunity_id' => $opportunity->id,
    'student_profile_id' => $studentProfile->id,
    'cv_document_id' => $validated['cv_document_id'],
    'cover_letter' => $validated['cover_letter'] ?? null,
    'status' => 'submitted',
]);

AuditLog::create([
    'user_id' => auth()->id(),
    'action' => 'placement_application_submitted',
    'auditable_type' => PlacementApplication::class,
    'auditable_id' => $application->id,
    'description' => 'Submitted an application for: ' . $opportunity->title,
    'new_values' => [
        'placement_opportunity_id' => $opportunity->id,
        'student_profile_id' => $studentProfile->id,
        'status' => 'submitted',
    ],
    'ip_address' => $request->ip(),
]);

        return redirect()
            ->route('student.opportunities.show', $opportunity)
            ->with('success', 'Your application has been submitted successfully.');
    }

    /**
     * Check whether an opportunity is accepting applications.
     */
  
private function ensureOpportunityIsAvailable(
    PlacementOpportunity $opportunity
): void {
    abort_unless(
        $opportunity->company &&
        $opportunity->company->verification_status === 'approved' &&
        $opportunity->status === 'open' &&
        (
            !$opportunity->application_deadline ||
            $opportunity->application_deadline->gte(today())
        ),
        404,
        'This opportunity is no longer accepting applications.'
    );
}

}
