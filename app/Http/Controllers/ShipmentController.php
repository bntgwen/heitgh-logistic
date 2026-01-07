<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        return view('track.index');
    }

    public function show(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required'
        ]);

        $shipment = Shipment::where('tracking_number', $request->tracking_number)
            ->first();

        if (!$shipment) {
            return back()->with('error', 'Tracking number not found!');
        }

        return view('track.index', compact('shipment'));
    }
}
