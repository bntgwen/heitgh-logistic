<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('shipment')
            ->latest()
            ->get();

        return view('order.index', compact('orders'));
    }

    public function create()
    {
        return redirect()->route('order.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_name'  => 'required',
            'phone'        => 'required',
            'service_type' => 'required',
            'item_type'    => 'required',
            'weight'       => 'required',
            'origin'       => 'required',
            'destination'  => 'required',
        ]);

        $order = Order::create($validated + [
            'note' => $request->note
        ]);

        Shipment::create([
            'order_id'        => $order->id,
            'tracking_number' => 'HTG-' . strtoupper(Str::random(8)),
            'service_type'    => $order->service_type,
            'origin'          => $order->origin,
            'destination'     => $order->destination,
            'status'          => 'Pending',
            'eta'             => now()->addDays(3),
        ]);

        return redirect()
            ->route('order.index')
            ->with('success', 'Order created successfully 🚀');
    }

    public function show(Order $order)
    {
        $order->load('shipment');
        return view('order.show', compact('order'));
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        if ($order->shipment) {
            $order->shipment->delete();
        }

        $order->delete();

        return redirect()
            ->route('order.index')
            ->with('success', 'Order deleted successfully!');
    }

    public function clear()
    {
        Shipment::query()->delete();
        Order::query()->delete();

        return redirect()
            ->route('order.index')
            ->with('success', 'All order history cleared!');
    }
}
