<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guard;
use App\Models\GuardDeployment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCoverDutyDays = GuardDeployment::where('is_cover', true)
            ->selectRaw('SUM(DATEDIFF(COALESCE(end_date, CURDATE()), deployment_date) + 1) AS total_days')
            ->value('total_days') ?? 0;

        $currentMonth = Carbon::now();
        $currentMonthCoverDutyDays = GuardDeployment::where('is_cover', true)
            ->whereYear('deployment_date', $currentMonth->year)
            ->whereMonth('deployment_date', $currentMonth->month)
            ->selectRaw('SUM(DATEDIFF(COALESCE(end_date, CURDATE()), deployment_date) + 1) AS total_days')
            ->value('total_days') ?? 0;

        $totalGuards = Guard::count();

        $pendingVetting = Guard::whereDoesntHave('vetting', function ($q) {
            $q->whereNotNull('recommendation');
        })->count();

        $approvedGuards = Guard::where('status','approved')->count();

        $deployedGuards = GuardDeployment::whereNull('end_date')->count();

        $pendingResume = GuardDeployment::where('status','pending_resume')
            ->whereNull('end_date')
            ->count();

        $resumedGuards = GuardDeployment::where('status','resumed')
            ->whereNull('end_date')
            ->count();

        $abandonedGuards = GuardDeployment::where('status','abandoned')
            ->whereNull('end_date')
            ->count();

        return view('dashboard', [
            'totalCoverDutyDays' => (int) $totalCoverDutyDays,
            'totalCoverDutyHours' => (int) $totalCoverDutyDays * 24,
            'currentMonthCoverDutyDays' => (int) $currentMonthCoverDutyDays,
            'currentMonthCoverDutyHours' => (int) $currentMonthCoverDutyDays * 24,
            'totalGuards' => $totalGuards,
            'pendingVetting' => $pendingVetting,
            'approvedGuards' => $approvedGuards,
            'deployedGuards' => $deployedGuards,
            'pendingResume' => $pendingResume,
            'resumedGuards' => $resumedGuards,
            'abandonedGuards' => $abandonedGuards,
        ]);
    }
}
