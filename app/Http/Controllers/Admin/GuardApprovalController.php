<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuardApprovalController extends Controller
{
    /**
     * Guards awaiting approval.
     */
    public function approvalDashboard()
    {
        $guards = Guard::with([
                'vetting',
                'assignedState',
            ])
            ->whereHas('vetting', function ($q) {
                $q->where('recommendation', 'recommended');
            })
            ->whereNull('approved_at') // not yet approved
            ->latest()
            ->paginate(10);

        return view('admin.guards.approval', compact('guards'));
    }

    /**
     * Approve a guard.
     */
    public function approve(Guard $guard)
    {
        // Ensure the guard was recommended by vetting
        if (!$guard->vetting || $guard->vetting->recommendation !== 'recommended') {
            return back()->with('error', 'Only recommended guards can be approved.');
        }

        $guard->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Guard approved successfully.');
    }

    /**
     * Reject a guard.
     */
    public function reject(Request $request, Guard $guard)
    {
        $request->validate([
            'reason' => 'nullable|string|max:1000',
        ]);

        $guard->update([
            'status'           => 'rejected',
            'rejected_at'      => now(),
            'rejection_reason' => $request->reason,
            'approved_by'      => Auth::id(),
        ]);

        return back()->with('success', 'Guard rejected successfully.');
    }

    /**
     * Optional: approved guards history.
     */
    public function approved()
    {
        $guards = Guard::with([
                'vetting',
                'assignedState',
            ])
            ->whereNotNull('approved_at')
            ->latest('approved_at')
            ->paginate(15);

        return view('admin.guards.approved', compact('guards'));
    }

    /**
     * Optional: rejected guards history.
     */
    public function rejected()
    {
        $guards = Guard::with([
                'vetting',
                'assignedState',
            ])
            ->whereNotNull('rejected_at')
            ->latest('rejected_at')
            ->paginate(15);

        return view('admin.guards.rejected', compact('guards'));
    }
}
