<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApplyStateFilter;
use App\Models\Client;
use App\Models\Contract;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    use ApplyStateFilter;

    public function index()
    {
        $query = Client::query();
        $query = $this->applyStateFilter($query, 'state_filter');
        $clients = $query->latest()->paginate(10);
        
        $states = $this->getFilterableStates();
        $selectedState = request()->get('state_filter', auth()->user()->state_id);
        
        return view('admin.clients.index', compact('clients', 'states', 'selectedState'));
    }

    public function create()
    {
        $states = $this->getFilterableStates();
        return view('admin.clients.create', compact('states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'nullable|email',
            'total_contract_amount' => 'required|numeric',
            'mou_date' => 'required|date',
            'deployment_date' => 'required|date',
            'start_date' => 'required|date',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'state_id' => 'nullable|exists:states,id',
        ]);

        $user = auth()->user();
        $data = $request->all();
        
        // Assign state to client
        if ($user->hasRole('super_admin') && $request->filled('state_id')) {
            $data['state_id'] = $request->state_id;
        } else {
            $data['state_id'] = $user->state_id;
        }

        $client = Client::create($data);

        $contract = Contract::create([
            'client_id' => $client->id,
            'contract_number' => 'CNT-' . strtoupper(Str::random(6)),
            'mou_date' => $request->mou_date,
            'deployment_date' => $request->deployment_date,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_contract_amount' => $request->total_contract_amount,
            'day_shift' => $request->day_shift,
            'night_shift' => $request->night_shift,
            'total_personnel' => $request->total_personnel,
            'state_id' => $data['state_id'],
        ]);

        // Save services
        foreach ($request->services as $service) {
            if (!empty($service['type'])) {
                $contract->services()->create([
                    'type' => $service['type'],
                    'qty' => $service['qty'] ?? 0,
                    'amount' => $service['amount'] ?? 0,
                ]);
            }
        }

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client created successfully');
    }

    public function show(Client $client)
    {
        $client->load(['contracts.services', 'surveys.items']);

        return view('admin.clients.show', compact('client'));
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return back()->with('success', 'Client deleted');
    }

    public function edit(Client $client)
    {
        $contract = $client->contracts()->latest()->first(); // or specific contract
        $services = $contract ? $contract->services : [];
        $states = $this->getFilterableStates();

        
        return view('admin.clients.edit', compact('client', 'contract', 'services', 'states'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'nullable|email',
            'total_contract_amount' => 'required|numeric',
        ]);

        $user = auth()->user();
        $data = $request->all();

        // Assign state to client
        if ($user->hasRole('super_admin') && $request->filled('state_id')) {
            $data['state_id'] = $request->state_id;
        } else {
            $data['state_id'] = $user->state_id;
        }

        // ================= CLIENT UPDATE =================
        $client->update([
            'name' => $request->name,
            'business_type' => $request->business_type,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'contact_person' => $request->contact_person,
            'contact_phone' => $request->contact_phone,
            'state_id' => $data['state_id'],
        ]);

        // ================= CONTRACT UPDATE =================
        $contract = $client->contracts()->latest()->first();

        if ($contract) {
            $contract->update([
                'mou_date' => $request->mou_date,
                'deployment_date' => $request->deployment_date,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_contract_amount' => $request->total_contract_amount,
                'day_shift' => $request->day_shift,
                'night_shift' => $request->night_shift,
                'total_personnel' => $request->total_personnel,
            ]);

            // ================= SERVICES UPDATE =================
            // Delete old services (simplest clean approach)
            $contract->services()->delete();

            if ($request->services) {
                foreach ($request->services as $service) {
                    $contract->services()->create([
                        'type' => $service['type'],
                        'qty' => $service['qty'],
                        'amount' => $service['amount'],
                        'total' => ($service['qty'] ?? 0) * ($service['amount'] ?? 0),
                    ]);
                }
            }
        }

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client & Contract updated successfully');
    }
}