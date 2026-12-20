<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientSite;
use App\Models\State;
use Illuminate\Http\Request;

class ClientSiteController extends Controller
{
    public function index()
    {
        $sites = ClientSite::with(['client', 'state_detail', 'lga_detail'])
            ->whereHas('client', function ($query) {
                $query->byUserState(auth()->user());
            })
            ->latest()
            ->paginate(10);

        return view('admin.client_sites.index', compact('sites'));
    }

    public function create()
    {
        $clients = Client::query()->byUserState(auth()->user())->get();
        $states = auth()->user()->hasRole('super_admin')
            ? State::with('lgas')->get()
            : collect([auth()->user()->state])->filter();

        return view('admin.client_sites.create', compact('clients', 'states'));
    }

    public function store(Request $request)
    {
        $client = Client::findOrFail($request->client_id);
        $this->authorizeClientState($client);

        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'site_name' => 'required|string',
            'state' => 'nullable|string',
            'lga' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        ClientSite::create([
            'client_id' => $request->client_id,
            'name' => $request->site_name,
            'state' => $request->state,
            'lga' => $request->lga,
            'address' => $request->address
        ]);

        return redirect()->route('admin.client-sites.index')
            ->with('success', 'Site created successfully');
    }

    public function edit($id)
    {
        $site = ClientSite::findOrFail($id);
        $this->authorizeClientState($site->client);

        $clients = Client::query()->byUserState(auth()->user())->get();
        $states = auth()->user()->hasRole('super_admin') ? State::with('lgas')->get() : collect([auth()->user()->state])->filter();

        return view('admin.client_sites.edit', compact('site', 'clients', 'states'));
    }

    protected function authorizeClientState($client)
    {
        if (auth()->user()->hasRole('super_admin')) {
            return;
        }

        if (! $client || $client->state_id !== auth()->user()->state_id) {
            abort(403, 'You are not authorized to access this client state.');
        }
    }

    public function update(Request $request, $id)
    {
        $site = ClientSite::findOrFail($id);
        $this->authorizeClientState($site->client);

        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
        ]);

        $site->update($data);

        return redirect()->route('admin.client-sites.index')
            ->with('success', 'Site updated');
    }

    public function destroy($id)
    {
        $site = ClientSite::findOrFail($id);
        $this->authorizeClientState($site->client);
        $site->delete();

        return back()->with('success', 'Site deleted');
    }
}