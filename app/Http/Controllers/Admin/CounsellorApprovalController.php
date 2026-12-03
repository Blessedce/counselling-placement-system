<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CounsellorProfile;
use Illuminate\Http\Request;
use App\Models\AuditLog;

class CounsellorApprovalController extends Controller
{
    public function index()
    {
        $counsellors = CounsellorProfile::with('user', 'reviewer')
            ->latest()
            ->paginate(15);

        return view('admin.counsellors.index', compact('counsellors'));
    }

    public function update(Request $request, CounsellorProfile $counsellor)
{
    $validated = $request->validate([
        'approval_status' => ['required', 'in:approved,rejected'],
        'rejection_reason' => [
            'required_if:approval_status,rejected',
            'nullable',
            'string',
            'max:1000',
        ],
    ]);

    $oldStatus = $counsellor->approval_status;
    $oldReason = $counsellor->rejection_reason;

    $counsellor->update([
        'approval_status' => $validated['approval_status'],
        'reviewed_by' => auth()->id(),
        'reviewed_at' => now(),
        'rejection_reason' => $validated['approval_status'] === 'rejected'
            ? $validated['rejection_reason']
            : null,
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'action' => 'counsellor_' . $validated['approval_status'],
        'auditable_type' => CounsellorProfile::class,
        'auditable_id' => $counsellor->id,
        'description' => ucfirst($validated['approval_status'])
            . ' counsellor: ' . $counsellor->user->name,
        'old_values' => [
            'approval_status' => $oldStatus,
            'rejection_reason' => $oldReason,
        ],
        'new_values' => [
            'approval_status' => $counsellor->approval_status,
            'rejection_reason' => $counsellor->rejection_reason,
        ],
        'ip_address' => $request->ip(),
    ]);

    return redirect()
        ->route('admin.counsellors.index')
        ->with('success', 'Counsellor status updated successfully.');
}
}