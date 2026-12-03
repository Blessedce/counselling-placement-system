<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use App\Models\AuditLog;

class CompanyApprovalController extends Controller
{
    public function index()
    {
        $companies = CompanyProfile::with('user', 'reviewer')
            ->latest()
            ->paginate(15);

        return view('admin.companies.index', compact('companies'));
    }

   public function update(Request $request, CompanyProfile $company)
{
    $validated = $request->validate([
        'verification_status' => ['required', 'in:approved,rejected'],
        'rejection_reason' => [
            'required_if:verification_status,rejected',
            'nullable',
            'string',
            'max:1000',
        ],
    ]);

    $oldStatus = $company->verification_status;
    $oldReason = $company->rejection_reason;

    $company->update([
        'verification_status' => $validated['verification_status'],
        'reviewed_by' => auth()->id(),
        'reviewed_at' => now(),
        'rejection_reason' => $validated['verification_status'] === 'rejected'
            ? $validated['rejection_reason']
            : null,
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'company_' . $validated['verification_status'],
        'auditable_type' => CompanyProfile::class,
        'auditable_id' => $company->id,
        'description' => ucfirst($validated['verification_status'])
            . ' company: ' . $company->company_name,
        'old_values' => [
            'verification_status' => $oldStatus,
            'rejection_reason' => $oldReason,
        ],
        'new_values' => [
            'verification_status' => $company->verification_status,
            'rejection_reason' => $company->rejection_reason,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('admin.companies.index')
        ->with('success', 'Company status updated successfully.');
}
}