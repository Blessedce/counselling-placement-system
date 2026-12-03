<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403, 'Student profile not found.');

        $applications = $studentProfile->placementApplications();

        $totalApplications = (clone $applications)->count();

        $pendingApplications = (clone $applications)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();

        $shortlistedApplications = (clone $applications)
            ->where('status', 'shortlisted')
            ->count();

        $acceptedApplications = (clone $applications)
            ->where('status', 'accepted')
            ->count();

        $recentApplications = $studentProfile->placementApplications()
            ->with('opportunity.company')
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'totalApplications',
            'pendingApplications',
            'shortlistedApplications',
            'acceptedApplications',
            'recentApplications'
        ));
    }
}
