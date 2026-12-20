<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contract;
use Barryvdh\DomPDF\Facade\Pdf;

class ContractController extends Controller
{
    public function mou(Contract $contract)
    {
        $contract->load('client', 'services');

        return view('admin.contracts.mou', compact('contract'));
    }

    public function downloadMou(Contract $contract)
    {
        $contract->load('client', 'services');

        $pdf = Pdf::loadView('admin.contracts.mou', compact('contract'));

        return $pdf->download('MOU_'.$contract->contract_number.'.pdf');
    }
}
