<?php

namespace App\Traits;

/**
 * Trait for applying state-based filtering to queries
 * Usage: use ApplyStateFilter; then call $this->applyStateFilter($query) in controllers
 */
trait ApplyStateFilter
{
    /**
     * Apply state-based filtering to a query
     * If user is not super_admin, only show their state data
     * If super_admin, show all data (or filter by selected state if provided)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $stateIdParameter Request parameter name for state filter (e.g., 'state_filter')
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function applyStateFilter($query, $stateIdParameter = null)
    {
        $user = auth()->user();

        if (!$user->hasRole('super_admin')) {
            // Non-super-admins only see their state data
            if ($user->state_id) {
                return $query->where('state_id', $user->state_id);
            }
        } else {
            // Super admins can filter by state if provided in request
            if ($stateIdParameter && request()->filled($stateIdParameter)) {
                $stateId = request()->get($stateIdParameter);
                return $query->where('state_id', $stateId);
            }
        }

        return $query;
    }

    /**
     * Get all states for filtering (super admin sees all, others see only their state)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    protected function getFilterableStates()
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin')) {
            return \App\Models\State::all();
        }

        return $user->state ? collect([$user->state]) : collect();
    }

    /**
     * Check if current user can access a specific state
     *
     * @param int|null $stateId
     * @return bool
     */
    protected function canAccessState($stateId)
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->state_id === $stateId;
    }

    /**
     * Abort if the current user is not allowed to access this state.
     */
    protected function enforceStateAccess($stateId)
    {
        if (auth()->user()->hasRole('super_admin')) {
            return;
        }

        if (auth()->user()->state_id && $stateId !== auth()->user()->state_id) {
            abort(403, 'You are not authorized to access records from this state.');
        }
    }
}
