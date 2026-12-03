<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CompanyProfile;
use App\Models\CounsellorProfile;
use App\Models\PlacementOpportunity;
use App\Models\PlacementApplication;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = User::whereHas('role', function ($query) {
            $query->where('name', 'Student');
        })->count();

        $totalCompanies = CompanyProfile::count();

        $totalCounsellors = CounsellorProfile::count();

        $pendingCounsellors = CounsellorProfile::where(
            'approval_status',
            'pending'
        )->count();

        $pendingCompanies = CompanyProfile::where(
            'verification_status',
            'pending'
        )->count();

        $totalOpportunities = PlacementOpportunity::count();

        $totalApplications = PlacementApplication::count();

        $pendingAppointments = Appointment::where(
            'status',
            'pending'
        )->count();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalCompanies',
            'totalCounsellors',
            'pendingCounsellors',
            'pendingCompanies',
            'totalOpportunities',
            'totalApplications',
            'pendingAppointments'
        ));
    }
}