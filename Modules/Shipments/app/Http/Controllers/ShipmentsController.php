<?php

namespace Modules\Shipments\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Shipments\Models\Shipment;
use Illuminate\Support\Str;
use Modules\Actors\Models\Actor;
use Modules\Customers\Models\Customer;
use Pest\ArchPresets\Custom;

/** @var \App\Models\User $user */

class ShipmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shipments = Shipment::all();
        $actors = Actor::all();
        return view('shipments::index', compact('shipments', 'actors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        return view('shipments::create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'customer_id' => ['required', 'numeric', 'exists:customers,id'],
            'delivery_adress' => ['required', 'string', 'min:2', 'max:500'],
            'recipient' => ['required', 'string', 'min:2', 'max:100'],
            'package_number' => ['required', 'numeric'],
            'total_weight' => ['required', 'numeric'],
            'total_volume' => ['nullable', 'numeric'],
            'value_package' => ['required', 'numeric'],
            'shipment_fees' => ['required', 'numeric'],
            'description' => ['nullable', 'string', 'min:10', 'max:1000']
        ]);

        do {
            $tracking_number = '';
            for ($i = 0; $i < 10; $i++) {
                $tracking_number .= random_int(0, 9);
            }
        } while (Shipment::where('tracking_number', $tracking_number)->exists());

        $customer = Customer::findOrFail($validated['customer_id']);

        if ($customer->account_balance < $validated['shipment_fees']) {
            return back()->with('failed', 'Solde insuffisant, veuillez recharger votre compte');
        }

        DB::transaction(function () use ($validated, $tracking_number, $customer) {
            Shipment::create([
                'customer_id' => $validated['customer_id'],
                'tracking_number' => $tracking_number,
                'shipment_date' => now(),
                'delivery_adress' => $validated['delivery_adress'],
                'recipient' => $validated['recipient'],
                'package_number' => $validated['package_number'],
                'total_weight' => $validated['total_weight'],
                'total_volume' => $validated['total_volume'],
                'value_package' => $validated['value_package'],
                'shipment_fees' => $validated['shipment_fees'],
                'description' => $validated['description'],
                'slug' => Str::slug($validated['recipient']) . '-' . $tracking_number
            ]);

            $customer->decrement('account_balance', $validated['shipment_fees']);
        });

        return redirect()->route('shipments.index')->with('success', 'Expédition crée avec succès');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('shipments::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('shipments::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}


    public function myShipments()
    {
        $id = Auth::user()->customer->id;
        $myShipments = Shipment::where('customer_id', $id)->get();
        return view('customers::shipments-list', compact('myShipments'));
    }
}
