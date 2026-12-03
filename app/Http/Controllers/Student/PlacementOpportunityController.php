<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PlacementOpportunity;
use Illuminate\Http\Request;

class PlacementOpportunityController extends Controller
{
    /**
     * Display available placement opportunities.
     */
    public function index()
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403, 'Student profile not found.');

        $opportunities = PlacementOpportunity::with('company')
    ->whereHas('company', function ($query) {
        $query->where('verification_status', 'approved');
    })
    ->where('status', 'open')
    ->where(function ($query) {
        $query->whereNull('application_deadline')
            ->orWhereDate('application_deadline', '>=', today());
    })
    ->latest('published_at')
    ->paginate(12);

        return view(
            'student.opportunities.index',
            compact('opportunities')
        );
    }


    /**
     * Display the opportunity creation form.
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
                'in:internship,attachment,graduate_trainee,full_time,part_time,volunteer',
            ],
            'description' => ['required', 'string'],
            'responsibilities' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'number_of_positions' => ['required', 'integer', 'min:1', 'max:65535'],
            'salary_range' => ['nullable', 'string', 'max:255'],
            'application_deadline' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
            'status' => ['required', 'in:draft,open'],
        ]);

        PlacementOpportunity::create([
            'company_profile_id' => $companyProfile->id,
            'created_by' => auth()->id(),
            'title' => $validated['title'],
            'industry' => $validated['industry'] ?? null,
            'location' => $validated['location'],
            'work_type' => $validated['work_type'],
            'employment_type' => $validated['employment_type'],
            'description' => $validated['description'],
            'responsibilities' => $validated['responsibilities'],
            'requirements' => $validated['requirements'],
            'number_of_positions' => $validated['number_of_positions'],
            'salary_range' => $validated['salary_range'] ?? null,
            'application_deadline' => $validated['application_deadline'] ?? null,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'open' ? now() : null,
        ]);

        return redirect()
            ->route('company.opportunities.index')
            ->with('success', $validated['status'] === 'draft'
                ? 'Your opportunity has been saved as a draft.'
                : 'Your opportunity has been published successfully.');
    }

    /**
     * Display an individual placement opportunity.
     */
    public function show(PlacementOpportunity $opportunity)
    {
        abort_unless(
    $opportunity->company &&
    $opportunity->company->verification_status === 'approved' &&
    $opportunity->status === 'open' &&
    (
        !$opportunity->application_deadline ||
        $opportunity->application_deadline->gte(today())
    ),
    404
);

        $opportunity->load('company');

        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403);

        $hasApplied = $opportunity->applications()
            ->where('student_profile_id', $studentProfile->id)
            ->exists();

        return view(
            'student.opportunities.show',
            compact('opportunity', 'hasApplied')
        );
    }
}