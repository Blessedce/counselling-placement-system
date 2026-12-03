<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\PlacementOpportunity;
use Illuminate\Http\Request;
use App\Models\AuditLog;

class PlacementOpportunityController extends Controller
{
    /**
     * Display opportunities belonging to the logged-in company.
     */
    public function index()
    {
        $companyProfile = auth()->user()->companyProfile;

        abort_unless($companyProfile, 403, 'Company profile not found.');

        abort_unless(
            $companyProfile->verification_status === 'approved',
            403,
            'Your company account has not been approved.'
        );

        $opportunities = PlacementOpportunity::where(
            'company_profile_id',
            $companyProfile->id
        )
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view(
            'company.opportunities.index',
            compact('opportunities')
        );
    }

    /**
     * Show the opportunity creation form.
     */
    public function create()
    {
        $companyProfile = auth()->user()->companyProfile;

        abort_unless($companyProfile, 403, 'Company profile not found.');

        abort_unless(
            $companyProfile->verification_status === 'approved',
            403,
            'Your company account has not been approved.'
        );

        return view('company.opportunities.create');
    }

    /**
 * Display a single company opportunity.
 */
/**
 * Display a single company opportunity and its applications.
 */
public function show(PlacementOpportunity $opportunity)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless($companyProfile, 403, 'Company profile not found.');

    abort_unless(
        $companyProfile->verification_status === 'approved',
        403,
        'Your company account has not been approved.'
    );

    abort_unless(
        $opportunity->company_profile_id === $companyProfile->id,
        403,
        'You are not authorized to view this opportunity.'
    );

    $opportunity->loadCount('applications');

    $applications = $opportunity->applications()
        ->with(['student.user', 'cvDocument'])
        ->latest()
        ->paginate(10);

    return view(
        'company.opportunities.show',
        compact('opportunity', 'applications')
    );
}
/**
 * Show the form for editing an opportunity.
 */
public function edit(PlacementOpportunity $opportunity)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless($companyProfile, 403, 'Company profile not found.');

    abort_unless(
        $companyProfile->verification_status === 'approved',
        403,
        'Your company account has not been approved.'
    );

    abort_unless(
        $opportunity->company_profile_id === $companyProfile->id,
        403,
        'You are not authorized to edit this opportunity.'
    );

    return view('company.opportunities.edit', compact('opportunity'));
}

/**
 * Close or reopen a placement opportunity.
 */

public function toggleStatus(Request $request, PlacementOpportunity $opportunity)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless($companyProfile, 403, 'Company profile not found.');

    abort_unless(
        $companyProfile->verification_status === 'approved',
        403,
        'Your company account has not been approved.'
    );

    abort_unless(
        $opportunity->company_profile_id === $companyProfile->id,
        403,
        'You are not authorized to manage this opportunity.'
    );

    $oldStatus = $opportunity->status;

    if ($opportunity->status === 'open') {
        $opportunity->update([
            'status' => 'closed',
        ]);

        $message = 'Opportunity closed successfully.';
    } elseif ($opportunity->status === 'closed') {
        abort_if(
            $opportunity->application_deadline &&
            $opportunity->application_deadline->isBefore(today()),
            422,
            'This opportunity cannot be reopened because its application deadline has passed.'
        );

        $opportunity->update([
            'status' => 'open',
            'published_at' => $opportunity->published_at ?? now(),
        ]);

        $message = 'Opportunity reopened successfully.';
    } else {
        abort(422, 'Only open or closed opportunities can be switched.');
    }

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'placement_opportunity_status_changed',
        'auditable_type' => PlacementOpportunity::class,
        'auditable_id' => $opportunity->id,
        'description' => 'Changed placement opportunity status: '
            . $opportunity->title . ' (' . $oldStatus . ' to ' . $opportunity->status . ')',
        'old_values' => [
            'status' => $oldStatus,
        ],
        'new_values' => [
            'status' => $opportunity->status,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('company.opportunities.show', $opportunity)
        ->with('success', $message);
}


/**
 * Delete a draft opportunity that has no applications.
 */

public function destroy(Request $request, PlacementOpportunity $opportunity)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless($companyProfile, 403, 'Company profile not found.');

    abort_unless(
        $companyProfile->verification_status === 'approved',
        403,
        'Your company account has not been approved.'
    );

    abort_unless(
        $opportunity->company_profile_id === $companyProfile->id,
        403,
        'You are not authorized to delete this opportunity.'
    );

    abort_unless(
        $opportunity->status === 'draft',
        403,
        'Only draft opportunities can be deleted.'
    );

    abort_if(
        $opportunity->applications()->exists(),
        403,
        'This opportunity cannot be deleted because it has applications.'
    );

    $deletedValues = [
        'title' => $opportunity->title,
        'company_profile_id' => $opportunity->company_profile_id,
        'location' => $opportunity->location,
        'employment_type' => $opportunity->employment_type,
        'status' => $opportunity->status,
    ];

    $opportunityId = $opportunity->id;

    $opportunity->delete();

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'placement_opportunity_deleted',
        'auditable_type' => PlacementOpportunity::class,
        'auditable_id' => $opportunityId,
        'description' => 'Deleted draft placement opportunity: '
            . $deletedValues['title'],
        'old_values' => $deletedValues,
        'new_values' => null,
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('company.opportunities.index')
        ->with('success', 'Draft opportunity deleted successfully.');
}

/**
 * Update an existing placement opportunity.
 */

public function update(Request $request, PlacementOpportunity $opportunity)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless($companyProfile, 403, 'Company profile not found.');

    abort_unless(
        $companyProfile->verification_status === 'approved',
        403,
        'Your company account has not been approved.'
    );

    abort_unless(
        $opportunity->company_profile_id === $companyProfile->id,
        403,
        'You are not authorized to update this opportunity.'
    );

    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'industry' => ['nullable', 'string', 'max:255'],
        'location' => ['required', 'string', 'max:255'],
        'work_type' => ['required', 'in:on_site,remote,hybrid'],
        'employment_type' => [
            'required',
            'in:internship,attachment,graduate_trainee,full_time,part_time,volunteer'
        ],
        'description' => ['required', 'string'],
        'responsibilities' => ['nullable', 'string'],
        'requirements' => ['nullable', 'string'],
        'number_of_positions' => ['required', 'integer', 'min:1', 'max:65535'],
        'salary_range' => ['nullable', 'string', 'max:255'],
        'application_deadline' => ['nullable', 'date', 'after_or_equal:today'],
        'status' => ['required', 'in:draft,open,closed,filled'],
    ]);

    $oldValues = $opportunity->only([
        'title',
        'industry',
        'location',
        'work_type',
        'employment_type',
        'number_of_positions',
        'application_deadline',
        'status',
    ]);

    if ($validated['status'] === 'open' && !$opportunity->published_at) {
        $validated['published_at'] = now();
    }

    if ($validated['status'] === 'draft') {
        $validated['published_at'] = null;
    }

    $opportunity->update($validated);
    $opportunity->refresh();

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'placement_opportunity_updated',
        'auditable_type' => PlacementOpportunity::class,
        'auditable_id' => $opportunity->id,
        'description' => 'Updated placement opportunity: ' . $opportunity->title,
        'old_values' => $oldValues,
        'new_values' => $opportunity->only([
            'title',
            'industry',
            'location',
            'work_type',
            'employment_type',
            'number_of_positions',
            'application_deadline',
            'status',
        ]),
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('company.opportunities.show', $opportunity)
        ->with('success', 'Placement opportunity updated successfully.');
}

    /**
     * Store a new placement opportunity.
     */
    
public function store(Request $request)
{
    $companyProfile = auth()->user()->companyProfile;

    abort_unless($companyProfile, 403, 'Company profile not found.');

    abort_unless(
        $companyProfile->verification_status === 'approved',
        403,
        'Your company account has not been approved.'
    );

    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'industry' => ['nullable', 'string', 'max:255'],
        'location' => ['required', 'string', 'max:255'],
        'work_type' => ['required', 'in:on_site,remote,hybrid'],
        'employment_type' => [
            'required',
            'in:internship,attachment,graduate_trainee,full_time,part_time,volunteer'
        ],
        'description' => ['required', 'string'],
        'responsibilities' => ['nullable', 'string'],
        'requirements' => ['nullable', 'string'],
        'number_of_positions' => ['required', 'integer', 'min:1', 'max:65535'],
        'salary_range' => ['nullable', 'string', 'max:255'],
        'application_deadline' => ['nullable', 'date', 'after_or_equal:today'],
        'status' => ['required', 'in:draft,open'],
    ]);

    $opportunity = PlacementOpportunity::create([
        'company_profile_id' => $companyProfile->id,
        'created_by' => auth()->id(),
        'title' => $validated['title'],
        'industry' => $validated['industry'] ?? null,
        'location' => $validated['location'],
        'work_type' => $validated['work_type'],
        'employment_type' => $validated['employment_type'],
        'description' => $validated['description'],
        'responsibilities' => $validated['responsibilities'] ?? null,
        'requirements' => $validated['requirements'] ?? null,
        'number_of_positions' => $validated['number_of_positions'],
        'salary_range' => $validated['salary_range'] ?? null,
        'application_deadline' => $validated['application_deadline'] ?? null,
        'status' => $validated['status'],
        'published_at' => $validated['status'] === 'open' ? now() : null,
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'placement_opportunity_created',
        'auditable_type' => PlacementOpportunity::class,
        'auditable_id' => $opportunity->id,
        'description' => 'Created placement opportunity: ' . $opportunity->title,
        'new_values' => [
            'title' => $opportunity->title,
            'status' => $opportunity->status,
            'company_profile_id' => $companyProfile->id,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('company.opportunities.index')
        ->with('success', 'Placement opportunity created successfully.');
}

}
