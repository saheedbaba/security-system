<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Guard;
use App\Models\GuardDeployment;
use App\Models\ClientSite;  
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GuardDeploymentController extends Controller
{

/**
     * Approved guards available for deployment.
     */
    public function deploymentDashboard()
    {
        $guards = Guard::with([
                'vetting',
                'assignedState',
            ])
            ->whereNotNull('approved_at') // already approved
            ->where('status', 'approved')
            ->whereDoesntHave('activeDeployment') // not currently deployed
            ->latest('approved_at')
            ->paginate(10);

        return view('admin.guards.deployment', compact('guards'));
    }

    /**
     * Show deployment form for a guard.
     */
    public function create(Guard $guard)
    {
        // Prevent deploying unapproved guards
        if (is_null($guard->approved_at)) {
            return redirect()
                ->route('admin.guards.deployment')
                ->with('error', 'This guard has not been approved.');
        }

        // Prevent deploying already active guards
        if ($guard->activeDeployment) {
            return redirect()
                ->route('admin.guards.active')
                ->with('error', 'This guard is already on active deployment.');
        }

        $clients = Client::with('sites')
            ->orderBy('name')
            ->get();

        return view('admin.guards.deploy-form', compact('guard', 'clients'));
    }

    /**
     * Store deployment record.
     */
    public function store(Request $request, Guard $guard)
    {

        // Ensure guard is approved
        if (is_null($guard->approved_at)) {
            return back()->with('error', 'Only approved guards can be deployed.');
        }

        // Ensure guard is not already deployed
        if ($guard->activeDeployment) {
            return back()->with('error', 'This guard already has an active deployment.');
        }

        $validated = $request->validate([
            'client_id'   => ['required', 'exists:clients,id'],
            'site_id'     => ['required', 'exists:client_sites,id'],
            'deployment_date'  => ['required', 'date'],
            'end_date'    => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'      => ['required', 'in:active,resumed,pending_resume'],
            'is_cover'    => ['nullable', 'boolean'],
            'note'        => ['nullable', 'string', 'max:1000'],
        ]);

        
        DB::transaction(function () use ($validated, $guard) {
        
        $site = ClientSite::findOrFail($validated['site_id']);

            GuardDeployment::create([
                'guard_id'    => $guard->id,
                'client_id'   => $validated['client_id'],
                'client_site_id'     => $validated['site_id'],
                'location' => $site->fullLocation(),
                'deployment_date'  => $validated['deployment_date'],
                'end_date'    => $validated['end_date'] ?? null,
                'status'      => $validated['status'],
                'is_cover'    => $validated['is_cover'] ?? false,
                'note'        => $validated['note'] ?? null,
                'assigned_by'  => Auth::id(),
                'state_id' => $site->state,
            ]);

            $guard->update([
                'status' => 'deployed',
            ]);
        });

        return redirect()
            ->route('admin.guards.active')
            ->with('success', 'Guard deployed successfully.');
    }

    /**
     * Guards currently on active duty.
     */
    public function activeGuards()
    {
        $guards = Guard::with([
                'assignedState',
                'activeDeployment.client',
                'activeDeployment.site',
            ])
            ->whereHas('activeDeployment')
            ->latest()
            ->paginate(15);

        return view('admin.guards.active', compact('guards'));
    }

    public function pendingResume(Request $request)
    {
        $status = $request->get('status', 'pending');

        // Base query
        $baseQuery = GuardDeployment::with([
            'guardRecord',
            'client',
            'site',
            'manager'
        ])
        ->where('is_cover', false)
        ->whereNotIn('status', ['completed']); // exclude completed deployments

        // Optional: restrict by user state
        if (!auth()->user()->hasRole('super_admin') && auth()->user()->state_id) {
            $baseQuery->where('state_id', auth()->user()->state_id);
        }

        // Clone for listing
        $query = clone $baseQuery;

        switch ($status) {

            case 'resumed':
                $query->where('status', 'resumed');
                break;

            case 'abandoned':
                $query->where('status', 'abandoned');
                break;

            case 'overdue':
                $query->where('status', 'pending_resume')
                    ->whereDate('deployment_date', '<=', now()->subDays(3));
                break;

            default: // pending
                $query->where('status', 'pending_resume');
                break;
        }

        $deployments = $query
            ->latest('deployment_date')
            ->paginate(15)
            ->withQueryString();

        // Counts
        $pendingCount = (clone $baseQuery)
            ->where('status', 'pending_resume')
            ->count();

        $resumedCount = (clone $baseQuery)
            ->where('status', 'resumed')
            ->count();

        $abandonedCount = (clone $baseQuery)
            ->where('status', 'abandoned')
            ->count();

        $overdueCount = (clone $baseQuery)
            ->where('status', 'pending_resume')
            ->whereDate('deployment_date', '<=', now()->subDays(3))
            ->count();

        return view('admin.deployments.pending_resume', compact(
            'deployments',
            'pendingCount',
            'resumedCount',
            'abandonedCount',
            'overdueCount',
            'status'
        ));
    }


    public function confirmResume(GuardDeployment $deployment)
    {
        
        $deployment = GuardDeployment::findOrFail($deployment->id);

        $deployment->update([
            'status' => 'resumed',
            'resumed_at'    => now(),
        ]);

        $deployment->guardRecord->update([
            'availability_status' => 'deployed',
        ]);

        return back()->with('success', 'Guard resumed duty successfully.');
    }

    public function markAbandoned(Request $request, GuardDeployment $deployment)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $deployment->update([
            'status'      => 'abandoned',
            'abandoned_at'       => now(),
            'confirmed_by'       => auth()->id(),
            'abandonment_reason' => $request->reason,
        ]);

        $deployment->guardRecord->update([
            'availability_status' => 'abandoned',
        ]);

        return back()->with('success', 'Guard marked as abandoned.');
    }

    public function scopePendingResume($query)
    {
        return $query
            ->where('status', 'pending_resume')
            ->whereNull('resumed_at');
    }

    public function scopeOverdue($query)
    {
        return $query
            ->where('status', 'pending_resume')
            ->whereNull('resumed_at')
            ->whereDate('deployment_date', '<=', Carbon::now()->subDays(3));
    }

    public function completedDeployments(Request $request)
    {
        $query = GuardDeployment::with([
            'guardRecord',
            'client',
            'site',
            'manager'
        ])
        ->where('status', 'completed')
        ->whereNotNull('end_date')
        ->where('is_cover', false);

        // Optional state filter
        if (!auth()->user()->hasRole('super_admin') && auth()->user()->state_id) {
            $query->where('state_id', auth()->user()->state_id);
        }

        // Search by guard name or phone
        if ($request->filled('guard')) {

            $search = $request->guard;

            $query->whereHas('guardRecord', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Search by client/site/location
        if ($request->filled('location')) {

            $search = $request->location;

            $query->where(function ($q) use ($search) {

                $q->where('location', 'like', "%{$search}%")

                ->orWhereHas('client', function ($client) use ($search) {
                    $client->where('name', 'like', "%{$search}%");
                })

                ->orWhereHas('site', function ($site) use ($search) {
                    $site->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by completion date
        if ($request->filled('date')) {

            $query->whereDate('end_date', $request->date);
        }

        $deployments = $query->latest('end_date')->paginate(15);

        return view('admin.deployments.completed', compact('deployments'));
    }
}

