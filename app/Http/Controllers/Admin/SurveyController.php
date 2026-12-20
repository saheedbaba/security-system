<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index()
    {
        $surveys = Survey::with(['client', 'items'])->latest()->paginate(15);

        return view('admin.surveys.index', compact('surveys'));
    }

    public function create(Client $client)
    {
        $client->load('sites');

        return view('admin.surveys.create', compact('client'));
    }

    public function store(Request $request, Client $client)
    {
        $validated = $request->validate([
            'client_site_id' => 'nullable|exists:client_sites,id',
            'location_address' => 'required|string',
            'facility_type' => 'nullable|string',
            'conducted_by' => 'required|string',
            'survey_datetime' => 'required|date',
            'other_notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.is_available' => 'nullable|in:yes,no',
            'items.*.remarks' => 'nullable|string',
        ]);

        if ($validated['client_site_id'] && ! $client->sites()->where('id', $validated['client_site_id'])->exists()) {
            return back()->withErrors(['client_site_id' => 'The selected site is not assigned to this client.'])->withInput();
        }

        $survey = Survey::create([
            'client_id' => $client->id,
            'client_site_id' => $validated['client_site_id'] ?? null,
            'client_name' => $client->name,
            'location_address' => $validated['location_address'],
            'facility_type' => $validated['facility_type'] ?? null,
            'conducted_by' => $validated['conducted_by'],
            'survey_datetime' => $validated['survey_datetime'],
            'other_notes' => $validated['other_notes'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            $survey->items()->create([
                'description' => $item['description'],
                'is_available' => $item['is_available'] === 'yes',
                'remarks' => $item['remarks'] ?? null,
            ]);
        }

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Survey created successfully.');
    }

    public function show(Survey $survey)
    {
        $survey->load(['client', 'items', 'client.sites']);

        return view('admin.surveys.show', compact('survey'));
    }
}
