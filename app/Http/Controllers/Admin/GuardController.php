<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApplyStateFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\Guard;
use App\Models\GuardGuarantor;
use App\Models\State;
use App\Models\Client;
use App\Models\GuardDeployment;
use App\Models\ClientSite;
use App\Models\GuardDocument;
use Barryvdh\DomPDF\Facade\Pdf;

class GuardController extends Controller
{
    use ApplyStateFilter;

    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Guard::query()->byUserState(auth()->user());

        // Apply state filter
        $query = $this->applyStateFilter($query, 'state_filter');

        // 🔍 Filter by guard name or phone
        if ($request->guard) {
            $guardSearch = $request->guard;
            $query->where(function ($q) use ($guardSearch) {
                $q->where('first_name', 'like', '%' . $guardSearch . '%')
                  ->orWhere('last_name', 'like', '%' . $guardSearch . '%')
                  ->orWhere('phone', 'like', '%' . $guardSearch . '%');
            });
        }
        
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $guards = $query->latest()->paginate(10)->appends($request->query());
        $states = State::all();
        $selectedState = request()->get('state_filter', auth()->user()->state_id);
    
        return view('admin.guards.index', compact('guards', 'search', 'states', 'selectedState'));
    }

    public function create()
    {
        $states = $this->getFilterableStates();
        return view('admin.guards.steps.step1', ['guard' => null, 'states' => $states]);
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:guards,phone',
            'state_of_origin' => 'required|exists:states,id',
            'lga' => 'required|exists:lgas,id',
            // Add other validation rules as needed
        ]);
        $data = $request->except(['photo', 'photo_data']);

        if (! auth()->user()->hasRole('super_admin') && auth()->user()->state_id) {
            $data['state_id'] = auth()->user()->state_id;
        }

                // Upload selected image
                if ($request->hasFile('photo')) {

                    $data['photo'] = $request->file('photo')
                        ->store('guard_passports', 'public');
                }

                // Webcam capture (Base64)
                if ($request->filled('photo_data')) {

                    if (preg_match('/^data:image\/(\w+);base64,/', $request->photo_data, $type)) {

                        $image = substr($request->photo_data, strpos($request->photo_data, ',') + 1);

                        $image = base64_decode($image);

                        $extension = strtolower($type[1]);

                        if ($extension == 'jpeg') {
                            $extension = 'jpg';
                        }

                        $filename = 'guard_'.time().'.'.$extension;

                        \Storage::disk('public')->put(
                            'guard_passports/'.$filename,
                            $image
                        );

                        $data['photo'] = 'guard_passports/'.$filename;
                    }
                }
        
        $guard = Guard::create($data);

        return redirect()->route('admin.guards.step', [$guard->id, 2]);
    }

    public function show(Guard $guard)
    {
        $this->enforceStateAccess($guard->state_id);

        $guard->load([
            'parent',
            'nextOfKin',
            'dependants',
            'employments',
            'educations',
            'guarantors',
            'references',
            'background',
            'vetting',
            'state',
            'local',
            'documents',
            'activeDeployment.client',
            'activeDeployment.site',
        ]);

        return view('admin.guards.show', compact('guard'));
    }

    public function step($id, $step)
    {
        $guard = Guard::findOrFail($id);
        $this->enforceStateAccess($guard->state_id);
        $states = $this->getFilterableStates();

        return view("admin.guards.steps.step{$step}", compact('guard', 'states'));
    }

    public function saveStep(Request $request, $id, $step)
    {
        $guard = Guard::findOrFail($id);
        $this->enforceStateAccess($guard->state_id);

        switch ($step) {

            case 1:

                $data = $request->except(['photo', 'photo_data']);

                
                // Upload selected image
                if ($request->hasFile('photo')) {

                    $data['photo'] = $request->file('photo')
                        ->store('guard_passports', 'public');
                }

                // Webcam capture (Base64)
                if ($request->filled('photo_data')) {

                    if (preg_match('/^data:image\/(\w+);base64,/', $request->photo_data, $type)) {

                        $image = substr($request->photo_data, strpos($request->photo_data, ',') + 1);

                        $image = base64_decode($image);

                        $extension = strtolower($type[1]);

                        if ($extension == 'jpeg') {
                            $extension = 'jpg';
                        }

                        $filename = 'guard_'.$guard->id.'_'.time().'.'.$extension;

                        \Storage::disk('public')->put(
                            'guard_passports/'.$filename,
                            $image
                        );

                        $data['photo'] = 'guard_passports/'.$filename;
                    }
                }
                
                $guard->update($data);

            break;

            case 2:
                $guard->parent()->updateOrCreate(
                    ['guard_id' => $guard->id],
                    $request->all()
                );
                break;

            case 3:
                $guard->nextOfKin()->updateOrCreate(
                    ['guard_id' => $guard->id],
                    $request->all()
                );
                break;

            case 4:

                // delete old records first
                $guard->dependants()->delete();

                if ($request->dependants) {
                    foreach ($request->dependants as $dep) {
                        if (!empty($dep['name'])) {
                            $guard->dependants()->create($dep);
                        }
                    }
                }

                break;
            case 5:

                $guard->employments()->delete();

                if ($request->employments) {
                    foreach ($request->employments as $emp) {
                        if (!empty($emp['job_title']) || !empty($emp['employer_name'])) {
                            $guard->employments()->create($emp);
                        }
                    }
                }

                break;

            case 6:

                $guard->educations()->delete();

                if ($request->educations) {
                    foreach ($request->educations as $edu) {
                        if (!empty($edu['qualification']) || !empty($edu['school_name'])) {
                            $guard->educations()->create($edu);
                        }
                    }
                }

                break;

            case 7:
                $guarantors = $request->input('guarantors', []);

                foreach ($guarantors as $index => $data) {
                    $payload = [
                        'name' => $data['name'] ?? null,
                        'date_of_birth' => $data['date_of_birth'] ?? null,
                        'sex' => $data['sex'] ?? null,
                        'marital_status' => $data['marital_status'] ?? null,
                        'phone' => $data['phone'] ?? null,
                        'email' => $data['email'] ?? null,
                        'state' => $data['state'] ?? null,
                        'lga' => $data['lga'] ?? null,
                        'occupation' => $data['occupation'] ?? null,
                        'relationship' => $data['relationship'] ?? null,
                        'years_known' => $data['years_known'] ?? null,
                        'residential_address' => $data['residential_address'] ?? null,
                        'permanent_address' => $data['permanent_address'] ?? null,
                        'employer_name' => $data['employer_name'] ?? null,
                        'employer_phone' => $data['employer_phone'] ?? null,
                        'id_type' => $data['id_type'] ?? null,
                    ];

                    if (empty(array_filter($payload, fn ($value) => $value !== null && $value !== '')) && empty($data['id'])) {
                        continue;
                    }

                    $guarantor = !empty($data['id'])
                        ? $guard->guarantors()->find($data['id'])
                        : null;

                    if ($guarantor) {
                        $guarantor->update($payload);
                    } else {
                        $guarantor = $guard->guarantors()->create($payload);
                    }

                    $idFile = $request->file("guarantors.{$index}.id_file");
                    if ($idFile instanceof \Illuminate\Http\UploadedFile) {
                        if ($guarantor->id_file && \Storage::disk('public')->exists($guarantor->id_file)) {
                            \Storage::disk('public')->delete($guarantor->id_file);
                        }

                        $path = $idFile->store('guarantors/id_cards', 'public');
                        $guarantor->update(['id_file' => $path]);
                    }
                }
                break;

            case 8:

                $data = [];

                if ($request->hasFile('passport_photo')) {
                    $data['passport_photo'] = $request->file('passport_photo')->store('guard_documents', 'public');
                }

                if ($request->hasFile('id_card')) {
                    $data['id_card'] = $request->file('id_card')->store('guard_documents', 'public');
                }

                if ($request->hasFile('certificate')) {
                    $data['certificate'] = $request->file('certificate')->store('guard_documents', 'public');
                }

                $guard->documents()->updateOrCreate(
                    ['guard_id' => $guard->id],
                    $data
                );

                $guardData = [];

                if ($request->hasFile('fingerprint_file')) {
                    $guardData['fingerprint_image'] = $request->file('fingerprint_file')->store('guard_fingerprints', 'public');
                }

                if ($request->filled('fingerprint_template')) {
                    $guardData['fingerprint_template'] = $request->input('fingerprint_template');
                }

                if ($request->filled('fingerprint_device')) {
                    $guardData['fingerprint_device'] = $request->input('fingerprint_device');
                }

                if ($request->filled('fingerprint_image') && ! $request->hasFile('fingerprint_file')) {
                    if (preg_match('/^data:image\/(\w+);base64,/', $request->input('fingerprint_image'), $type)) {
                        $imageData = base64_decode(substr($request->input('fingerprint_image'), strpos($request->input('fingerprint_image'), ',') + 1));
                        $extension = $type[1] === 'jpeg' ? 'jpg' : $type[1];
                        $fileName = 'guard_fingerprint_'.$guard->id.'_'.time().'.'.$extension;
                        \Storage::disk('public')->put('guard_fingerprints/'.$fileName, $imageData);
                        $guardData['fingerprint_image'] = 'guard_fingerprints/'.$fileName;
                    }
                }

                if (! empty($guardData)) {
                    $guardData['fingerprint_captured_at'] = now();
                    $guard->update($guardData);
                }

            break;
        }

        return redirect()->route('admin.guards.step', [$guard->id, $step + 1]);
    }

    public function submit($id)
    {
        $guard = Guard::findOrFail($id);
        $this->enforceStateAccess($guard->state_id);

        if ($guard->documents->count() < 1 || $guard->guarantors->count() < 1) {
            return back()->with('error', 'Application is incomplete.');
        }
        // Mark as submitted
        $guard->status = 'submitted';
        $guard->submitted_at = now();
        $guard->save();

        return redirect()->route('admin.guards.index')
            ->with('success', 'Guard application submitted successfully.');
    }

    public function updateStatus($id, $status)
    {
        $guard = Guard::findOrFail($id);
        $this->enforceStateAccess($guard->state_id);

        $guard->update(['status' => $status]);

        return back()->with('success', 'Status updated');
    }

    public function destroy(Guard $guard)
    {
        $this->enforceStateAccess($guard->state_id);

        // Prevent deletion if the guard currently has an active deployment
        if ($guard->activeDeployment()->exists()) {
            return back()->with(
                'error',
                'This guard cannot be deleted because he is currently deployed.'
            );
        }

        // Prevent deletion if the guard currently has an active cover duty
        if ($guard->activeCoverDuty()->exists()) {
            return back()->with(
                'error',
                'This guard cannot be deleted because he is currently assigned to a cover duty.'
            );
        }

        // Soft delete the guard
        $guard->delete();

        return redirect()
            ->route('admin.guards.index')
            ->with('success', 'Guard has been removed successfully.');
    }

    public function destroyGuarantor(Guard $guard, GuardGuarantor $guarantor)
    {
        $this->enforceStateAccess($guard->state_id);

        if ($guarantor->guard_id !== $guard->id) {
            abort(404);
        }

        $guarantor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Guarantor removed successfully.',
        ]);
    }
   public function approve(Guard $guard)
    {
        $this->enforceStateAccess($guard->state_id);

        $guard->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Guard approved successfully.');
    }

    public function reject(Request $request, $id)
    {
        $guard = Guard::findOrFail($id);
        $this->enforceStateAccess($guard->state_id);

        if ($guard->status !== 'submitted') {
            return back()->with('error', 'Invalid action.');
        }

        $request->validate([
            'reason' => 'required|string|max:255'
        ]);

        $guard->status = 'rejected';
        $guard->rejected_at = now();
        $guard->rejection_reason = $request->reason;

        $guard->save();

        return back()->with('success', 'Application rejected.');
    }

    public function approvalDashboard()
    {
        $guards = Guard::query()
            ->byUserState(auth()->user())
            ->with('vetting')
            ->whereHas('vetting', function ($q) {
                $q->whereIn('recommendation', ['recommended', 'preliminary_recommendation']);
            })
            ->whereNull('approved_at') // not yet approved
            ->latest()
            ->paginate(10);

        return view('admin.guards.approval', compact('guards'));
    }

    public function deploymentDashboard()
    {
        $guards = Guard::query()
            ->byUserState(auth()->user())
            ->with('vetting')
            ->whereNotNull('approved_at') // approved guards only
            ->whereDoesntHave('activeDeployment') // not currently deployed
            ->latest()
            ->paginate(10);

        $clients = Client::with('sites')->get();

        return view('admin.guards.deployment', compact('guards', 'clients'));
    }

    public function deployments(Request $request)
    {
        $query = Guard::with(['activeDeployment.manager', 'activeDeployment.client.sites'])
            ->whereHas('activeDeployment');

        // Apply state filter
        $query = $this->applyStateFilter($query, 'state_filter');

        // =========================
        // Search by Location or Client
        // =========================
        if ($request->filled('location')) {

            $search = $request->location;

            $query->whereHas('activeDeployment', function ($q) use ($search) {

                $q->where(function ($deployment) use ($search) {

                    $deployment->where('location', 'like', "%{$search}%")

                        ->orWhereHas('client', function ($client) use ($search) {
                            $client->where('name', 'like', "%{$search}%");
                        });

                });

            });

        }


        // =========================
        // Filter by Deployment Date
        // =========================
        if ($request->filled('date')) {

            $query->whereHas('activeDeployment', function ($q) use ($request) {

                $q->whereDate('deployment_date', $request->date);

            });

        }


        // =========================
        // Search by Guard
        // =========================
        if ($request->filled('guard')) {

            $guard = $request->guard;

            $query->where(function ($q) use ($guard) {

                $q->where('first_name', 'like', "%{$guard}%")
                ->orWhere('last_name', 'like', "%{$guard}%")
                ->orWhere('phone', 'like', "%{$guard}%")
                ->orWhereRaw("CONCAT(first_name,' ',last_name) LIKE ?", ["%{$guard}%"])
                ->orWhereRaw("CONCAT(last_name,' ',first_name) LIKE ?", ["%{$guard}%"]);

            });

        }

        $guards = $query->latest()->paginate(10)->appends($request->query());
        $states = $this->getFilterableStates();
        $selectedState = request()->get('state_filter', auth()->user()->state_id);

        return view('admin.guards.deployments', compact('guards', 'states', 'selectedState'));
    }

    public function activeGuards()
    {
        $guards = Guard::query()
            ->byUserState(auth()->user())
            ->with('activeDeployment.client.sites')
            ->whereHas('activeDeployment')
            ->paginate(20);

        return view('admin.guards.active', compact('guards'));
    }

    public function activeDeployment()
    {
        return $this->hasOne(GuardDeployment::class)
            ->whereNull('end_date')
            ->where('is_cover', false)
            ->whereIn('status', ['active', 'resumed']);
    }

    public function coverDuties(Request $request)
    {
       $coverDuties = GuardDeployment::with([
            'guardRecord.activeDeployment.client.sites',
            'client',
            'site',
            'manager'
        ])
            ->where('is_cover', true)
            ->latest()
            ->paginate(10);
            //dd($coverDuties);

        $totalCoverDutyDays = GuardDeployment::where('is_cover', true)
            ->selectRaw('SUM(DATEDIFF(COALESCE(end_date, CURDATE()), deployment_date) + 1) AS total_days')
            ->value('total_days') ?? 0;

        $currentMonth = Carbon::now();
        $currentMonthCoverDutyDays = GuardDeployment::where('is_cover', true)
            ->whereYear('deployment_date', $currentMonth->year)
            ->whereMonth('deployment_date', $currentMonth->month)
            ->selectRaw('SUM(DATEDIFF(COALESCE(end_date, CURDATE()), deployment_date) + 1) AS total_days')
            ->value('total_days') ?? 0;

        $coverDutyMonthlyTotals = GuardDeployment::selectRaw(
                'guard_deployments.guard_id, guards.first_name, guards.last_name, YEAR(guard_deployments.deployment_date) as year, MONTH(guard_deployments.deployment_date) as month, SUM(DATEDIFF(COALESCE(guard_deployments.end_date, CURDATE()), guard_deployments.deployment_date) + 1) as total_days'
            )
            ->join('guards', 'guards.id', '=', 'guard_deployments.guard_id')
            ->where('is_cover', true)
            ->groupBy('guard_deployments.guard_id', 'guards.first_name', 'guards.last_name', 'year', 'month')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->orderBy('guards.first_name')
            ->get()
            ->map(function ($item) {
                return [
                    'guard_name' => trim($item->first_name . ' ' . $item->last_name),
                    'month' => Carbon::create($item->year, $item->month, 1)->format('F Y'),
                    'days' => (int) $item->total_days,
                    'hours' => (int) $item->total_days * 24,
                ];
            });

        return view('admin.guards.cover_duties', compact(
            'coverDuties',
            'totalCoverDutyDays',
            'currentMonthCoverDutyDays',
            'coverDutyMonthlyTotals'
        ));
    }

    /**
     * Show monthly biometric headcount (guards who captured fingerprints)
     */
    public function headCount(Request $request)
    {
        $monthInput = $request->get('month');
        if ($monthInput && str_contains($monthInput, '-')) {
            [$year, $month] = explode('-', $monthInput) + [Carbon::now()->year, Carbon::now()->month];
            $year = (int) $year;
            $month = (int) $month;
        } else {
            $now = Carbon::now();
            $month = $request->get('month', $now->month);
            $year = $request->get('year', $now->year);
        }

        $name = $request->get('name');
        $stateFilter = $request->get('state_filter');

        $query = Guard::query();
        $query = $this->applyStateFilter($query, 'state_filter');

        $query->whereNotNull('fingerprint_captured_at')
              ->whereYear('fingerprint_captured_at', $year)
              ->whereMonth('fingerprint_captured_at', $month);

        if ($name) {
            $query->where(function ($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                  ->orWhere('last_name', 'like', "%{$name}%")
                  ->orWhere('phone', 'like', "%{$name}%");
            });
        }

        if ($stateFilter) {
            $query->where('state_id', $stateFilter);
        }

        $guards = $query->orderBy('last_name')->paginate(25)->appends($request->query());

        $total = $guards->total();
        $states = State::orderBy('name')->get();

        return view('admin.guards.headcount', compact('guards', 'month', 'year', 'total', 'states'));
    }

    /**
     * Download PDF list of guards who captured biometric in the given month
     */
    public function downloadHeadCount(Request $request)
    {
        // accept YYYY-MM or separate month/year query params
        $monthInput = $request->get('month');
        if ($monthInput && str_contains($monthInput, '-')) {
            [$year, $month] = explode('-', $monthInput) + [Carbon::now()->year, Carbon::now()->month];
            $year = (int) $year;
            $month = (int) $month;
        } else {
            $month = $request->get('month', Carbon::now()->month);
            $year = $request->get('year', Carbon::now()->year);
        }

        $name = $request->get('name');
        $stateFilter = $request->get('state_filter');

        $query = Guard::query();
        $query = $this->applyStateFilter($query, 'state_filter');

        $query->whereNotNull('fingerprint_captured_at')
              ->whereYear('fingerprint_captured_at', $year)
              ->whereMonth('fingerprint_captured_at', $month);

        if ($name) {
            $query->where(function ($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                  ->orWhere('last_name', 'like', "%{$name}%")
                  ->orWhere('phone', 'like', "%{$name}%");
            });
        }

        if ($stateFilter) {
            $query->where('state_id', $stateFilter);
        }

        $guards = $query->orderBy('last_name')->get();

        $monthName = Carbon::create($year, $month, 1)->format('F Y');

        $pdf = Pdf::loadView('admin.guards.headcount_pdf', compact('guards', 'monthName'));

        return $pdf->download(sprintf('headcount_%s_%s.pdf', $year, str_pad($month, 2, '0', STR_PAD_LEFT)));
    }

    /**
     * Download headcount as CSV
     */
    public function downloadHeadCountCsv(Request $request)
    {
        $monthInput = $request->get('month');
        if ($monthInput && str_contains($monthInput, '-')) {
            [$year, $month] = explode('-', $monthInput) + [Carbon::now()->year, Carbon::now()->month];
            $year = (int) $year;
            $month = (int) $month;
        } else {
            $month = $request->get('month', Carbon::now()->month);
            $year = $request->get('year', Carbon::now()->year);
        }

        $name = $request->get('name');
        $stateFilter = $request->get('state_filter');

        $query = Guard::query();
        $query = $this->applyStateFilter($query, 'state_filter');

        $query->whereNotNull('fingerprint_captured_at')
              ->whereYear('fingerprint_captured_at', $year)
              ->whereMonth('fingerprint_captured_at', $month);

        if ($name) {
            $query->where(function ($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                  ->orWhere('last_name', 'like', "%{$name}%")
                  ->orWhere('phone', 'like', "%{$name}%");
            });
        }

        if ($stateFilter) {
            $query->where('state_id', $stateFilter);
        }

        $guards = $query->orderBy('last_name')->get();

        $filename = sprintf('headcount_%s_%s.csv', $year, str_pad($month, 2, '0', STR_PAD_LEFT));

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['First Name', 'Last Name', 'Phone', 'State', 'Captured At'];

        $callback = function() use ($guards, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);
            foreach ($guards as $g) {
                fputcsv($handle, [
                    $g->first_name,
                    $g->last_name,
                    $g->phone,
                    optional($g->assignedState)->name ?? '',
                    optional($g->fingerprint_captured_at)->toDateTimeString() ?? '',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function showCoverDutyForm($id)
    {
        $guard = Guard::with('activeDeployment')->findOrFail($id);

        if (! $guard->activeDeployment) {
            return back()->with('error', 'Guard must have an active deployment before assigning cover duty.');
        }

        $clients = Client::with('sites')->get();

        return view('admin.guards.cover_duty', compact('guard', 'clients'));
    }

    public function storeCoverDuty(Request $request, $id)
    {
        $guard = Guard::with('activeDeployment')->findOrFail($id);

        if (! $guard->activeDeployment) {
            return back()->with('error', 'Guard must have an active deployment before assigning cover duty.');
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'client_site_id' => 'required|exists:client_sites,id',
            'deployment_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:deployment_date',
            'note' => 'nullable|string|max:255',
        ]);

        $site = ClientSite::findOrFail($validated['client_site_id']);

        if ($site->client_id != $validated['client_id']) {
            return back()->withErrors(['client_id' => 'The selected site does not belong to the selected client.'])->withInput();
        }

        if ($guard->activeDeployment->client_site_id == $site->id) {
            return back()->withErrors(['client_site_id' => 'Cover duty must be assigned to a different site than the guard\'s current deployment.'])->withInput();
        }

        $guard->deployments()->create([
            'client_id' => $validated['client_id'],
            'client_site_id' => $validated['client_site_id'],
            'deployment_date' => $validated['deployment_date'],
            'end_date' => $validated['end_date'],
            'assigned_by' => auth()->id(),
            'is_cover' => true,
            'location' => $site->fullLocation(),
        ]);

        return redirect()->route('admin.guards.cover.duties')
            ->with('success', 'Cover duty assigned successfully.');
    }

    public function deploymentLetter($id)
    {
        $guard = Guard::with(['deployments' => function ($q) {
            $q->whereNull('end_date');
        }, 'deployments.client.sites'])->findOrFail($id);

        $deployment = $guard->deployments->first();
                
        if (!$deployment) {
            return back()->with('error', 'No active deployment found');
        }

        $pdf = Pdf::loadView('admin.guards.deployment_letter', compact('guard', 'deployment'));

        return $pdf->download('deployment_letter_' . $guard->id . '.pdf');
    }

    public function endDeployment($deploymentId)
    {
        $deployment = GuardDeployment::findOrFail($deploymentId);

        // Prevent ending an already ended deployment
        if ($deployment->end_date) {
            return back()->with('error', 'Deployment has already been ended.');
        }

        $deployment->update([
            'status'   => 'completed',
            'end_date' => now(),
        ]);

        // Guard becomes available for redeployment
        $deployment->guardRecord->update([
            'availability_status' => 'available'
        ]);

        return back()->with('success', 'Deployment ended successfully.');
    }   

    public function showReassignForm($id)
    {
        $guard = Guard::findOrFail($id);
        $clients = Client::with('sites')->get();

        return view('admin.guards.reassign', compact('guard', 'clients'));
    }

    public function reassign(Request $request, $id)
    {
        $guard = Guard::findOrFail($id);

        // Close current deployment
        $guard->deployments()
            ->whereNull('end_date')
            ->update(['end_date' => now()]);

        // Create new deployment
        $guard->deployments()->create([
            'client_id' => $request->client_id,
            'client_site_id'=>$request->client_site_id,
            'deployment_date' => $request->deployment_date,
            'assigned_by' => auth()->id(),
        ]);

        $guard->update([
            'status' => 'deployed'
        ]);

        return redirect()->route('admin.guards.deployments')
            ->with('success', 'Guard reassigned successfully');
    }

    public function deploymentHistory($id)
    {
        $guard = Guard::with([
            'deployments' => function ($q) {
                $q->where('is_cover', false)
                ->where('status', '!=', 'abandoned')
                ->latest('deployment_date');
            },
            'deployments.client',
            'deployments.site',
            'deployments.manager',
        ])->findOrFail($id);

        return view('admin.guards.history', compact('guard'));
    }
    
    public function showFingerprintScan($id)
    {
        $guard = Guard::findOrFail($id);

        return view('admin.guards.fingerprint_scan', compact('guard'));
    }

    public function scanFingerprintDevice(Request $request, $id)
    {
        $guard = Guard::findOrFail($id);

        try {
            $scannerHost = rtrim(config('biometrics.scanner_host'), '/');
            $response = Http::timeout(15)->post($scannerHost.'/scan', [
                'action' => 'scan',
                'guard_id' => $guard->id,
                'guard_name' => $guard->first_name . ' ' . $guard->last_name,
            ]);

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Local scanner bridge returned an error.',
                    'details' => $response->body(),
                ], 500);
            }

            $data = $response->json();

            return response()->json(array_merge([
                'success' => true,
                'device' => $data['device'] ?? 'Control Vault w/ Fingerprint Touch Sensor by Broadcom Corporation',
                'template' => $data['template'] ?? null,
                'image' => $data['image'] ?? null,
                'message' => $data['message'] ?? 'Fingerprint scan completed.',
            ], $data));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to reach the local scanner bridge. Start the scanner service and verify it is running.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function saveFingerprint(Request $request, $id)
    {
        // If accessed via GET, redirect to scan page
        if ($request->method() === 'GET') {
            return redirect()->route('admin.guards.fingerprint.scan', $id);
        }

        $guard = Guard::findOrFail($id);

        $request->validate([
            'fingerprint_template' => 'nullable|string',
            'fingerprint_device' => 'nullable|string|max:255',
            'fingerprint_image' => 'nullable|string',
            'fingerprint_file' => 'nullable|file|image|max:10240',
        ]);

        $guardData = [];

        if ($request->hasFile('fingerprint_file')) {
            $guardData['fingerprint_image'] = $request->file('fingerprint_file')->store('guard_fingerprints', 'public');
        }

        if ($request->filled('fingerprint_image') && ! $request->hasFile('fingerprint_file')) {
            if (preg_match('/^data:image\/(\w+);base64,/', $request->input('fingerprint_image'), $type)) {
                $imageData = base64_decode(substr($request->input('fingerprint_image'), strpos($request->input('fingerprint_image'), ',') + 1));
                $extension = $type[1] === 'jpeg' ? 'jpg' : $type[1];
                $fileName = 'guard_fingerprint_'.$guard->id.'_'.time().'.'.$extension;
                \Storage::disk('public')->put('guard_fingerprints/'.$fileName, $imageData);
                $guardData['fingerprint_image'] = 'guard_fingerprints/'.$fileName;
            }
        }

        if ($request->filled('fingerprint_template')) {
            $guardData['fingerprint_template'] = $this->normalizeFingerprintTemplate($request->input('fingerprint_template'));
        }

        if ($request->filled('fingerprint_device')) {
            $guardData['fingerprint_device'] = $request->input('fingerprint_device');
        }

        if (! empty($guardData)) {
            $guardData['fingerprint_captured_at'] = now();
            $guard->update($guardData);
        }

        return back()->with('success', 'Fingerprint saved successfully.');
    }

    private function normalizeFingerprintTemplate(string $template): string
    {
        $template = trim($template);

        if (str_starts_with($template, 'data:')) {
            if (preg_match('#^data:[^;]+;base64,(.+)$#', $template, $matches)) {
                $template = $matches[1];
            }
        }

        $template = preg_replace('/\s+/', '', $template);
        $template = strtr($template, '+/', '-_');

        return rtrim($template, '=');
    }

    public function showBulkAssignmentForm()
    {
        $user = auth()->user();
        
        // Apply state filter to clients
        $clients = Client::query();
        if (!$user->hasRole('super_admin') && $user->state_id) {
            $clients = $clients->where('state_id', $user->state_id);
        }
        $clients = $clients->with('sites')->get();
        
        // Apply state filter to guards
        $availableGuards = Guard::whereDoesntHave('activeDeployment')
            ->where('status', ['approved', 'deployed'])
            ->where('availability_status', 'available');
        if (!$user->hasRole('super_admin') && $user->state_id) {
            $availableGuards = $availableGuards->where('state_id', $user->state_id);
        }
        $availableGuards = $availableGuards->get();

        return view('admin.guards.bulk-assignment', compact('clients', 'availableGuards'));
    }

    public function storeBulkAssignment(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'guard_ids' => 'required|array|min:1',
            'guard_ids.*' => 'required|integer|exists:guards,id',
            'client_site_id' => 'required|integer|exists:client_sites,id',
            'deployment_date' => 'required|date',
        ]);

        $site = ClientSite::findOrFail($validated['client_site_id']);
        
        // Check if user can access this site's state
        if (!$user->hasRole('super_admin') && $site->state != $user->state_id) {
            return back()->with('error', 'You do not have permission to deploy to this location.');
        }

        $guardIds = $validated['guard_ids'];
        $deploymentDate = $validated['deployment_date'];
        $stateId = $site->state;

        $successCount = 0;
        $failedGuards = [];

        
        foreach ($guardIds as $guardId) {
            try {
                $guard = Guard::findOrFail($guardId);

                // Check user permission to deploy this guard
                if (!$user->hasRole('super_admin') && $guard->state_id != $user->state_id) {
                    $failedGuards[] = $guard->first_name . ' ' . $guard->last_name . ' (not in your state)';
                    continue;
                }

                // Check if guard already has active deployment
                if ($guard->activeDeployment) {
                    $failedGuards[] = $guard->first_name . ' ' . $guard->last_name . ' (already deployed)';
                    continue;
                }

                // Create deployment
                GuardDeployment::create([
                    'guard_id' => $guardId,
                    'client_id' => $site->client_id,
                    'client_site_id' => $site->id,
                    'location' => $site->fullLocation(),
                    'deployment_date' => $deploymentDate,
                    'assigned_by' => auth()->id(),
                    'is_cover' => false,
                    'state_id' => $stateId,
                ]);

                $guard->update([
                    'status' => 'deployed'
                ]);

                $successCount++;
            } catch (\Exception $e) {
                $failedGuards[] = 'Guard ID: ' . $guardId;
            }
        }

        $message = "$successCount guard(s) deployed successfully.";
        if (!empty($failedGuards)) {
            $message .= ' Failed: ' . implode(', ', $failedGuards);
        }

        return back()->with('success', $message);
    }

    public function markInactive(Guard $guard)
    {
        // Prevent inactivating a guard with an active deployment
        $active = $guard->deployments()
            ->whereNull('end_date')
            ->whereIn('status', ['pending_resume', 'resumed'])
            ->exists();

        if ($active) {
            return back()->with('error', 'Guard still has an active deployment.');
        }

        $guard->update([
            'availability_status' => 'inactive',
        ]);

        return back()->with('success', 'Guard marked as inactive.');
    }
    
}