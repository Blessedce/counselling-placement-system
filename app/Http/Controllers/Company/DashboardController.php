<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\PlacementOpportunity;
use App\Models\PlacementApplication;

class DashboardController extends Controller
{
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
        );

        $totalOpportunities = (clone $opportunities)->count();

        $openOpportunities = (clone $opportunities)
            ->where('status', 'open')
            ->count();

        $applications = PlacementApplication::whereHas(
            'opportunity',
            function ($query) use ($companyProfile) {
                $query->where('company_profile_id', $companyProfile->id);
            }
        );

        $totalApplications = (clone $applications)->count();

        $pendingApplications = (clone $applications)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();

        return view('company.dashboard', compact(
            'totalOpportunities',
            'openOpportunities',
            'totalApplications',
            'pendingApplications'
        ));
    }
}