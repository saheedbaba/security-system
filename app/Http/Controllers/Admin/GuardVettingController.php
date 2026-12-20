<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guard;

class GuardVettingController extends Controller
{
    public function index(Request $request)
    {
        $query = Guard::with(['vetting'])->select('id', 'first_name', 'last_name', 'middle_name', 'phone', 'created_at');
        // 🔍 FILTERS
        if ($request->status == 'not_vetted') {
            $query->whereDoesntHave('vetting');
        }

        if ($request->status == 'recommended') {
            $query->whereHas('vetting', function ($q) {
                $q->where('recommendation', 'recommended');
            });
        }

        if ($request->status == 'preliminary_recommendation') {
            $query->whereHas('vetting', function ($q) {
                $q->where('recommendation', 'preliminary_recommendation');
            });
        }

        if ($request->status == 'not_recommended') {
            $query->whereHas('vetting', function ($q) {
                $q->where('recommendation', 'not_recommended');
            });
        }

        $guards = $query->latest()->paginate(10);

        return view('admin.vetting.index', compact('guards'));
    }

    public function create($id)
    {
        $guard = Guard::with('vetting')->findOrFail($id);

        return view('admin.guards.vetting', compact('guard'));
    }

    public function storeVetting(Request $request, $id)
    {
        $guard = Guard::findOrFail($id);

        $data = $request->validate([
            'application_complete' => 'required|boolean',
            'guarantor_complete' => 'required|boolean',
            'applicant_verified' => 'required|boolean',
            'guarantor_verified' => 'required|boolean',
            'vetting_comment' => 'nullable|string',
            'verification_date' => 'nullable|date',
            'verification_time' => 'nullable',
            'recommendation' => 'nullable|in:recommended,preliminary_recommendation,not_recommended',
            'deployment_date' => 'nullable|date',
            'deployment_location' => 'nullable|string',
            'manager_comment' => 'nullable|string',
        ]);

        $data['vetting_officer_id'] = auth()->id();

        $guard->vetting()->updateOrCreate(
            ['guard_id' => $guard->id],
            $data
        );

        return redirect()
            ->route('admin.guards.vetting.index', $guard->id)
            ->with('success', 'Vetting record saved successfully');
    }

}
