<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Enums\OrderStatus;

class OrdersController extends Controller
{
    // LISTA
    public function index(Request $req)
    {
        // Policy: viewAny su Order
        $this->authorize('viewAny', Order::class);

        $q = Order::query();

        // Se è operator, limita per company_id (il check è nel controller, non nella policy)
        if (auth()->user()->isOperator()) {
            $q->where('company_id', auth()->user()->company_id);
        }

        $orders = $q->latest()->paginate(20);
        return view('orders.index', compact('orders'));
    }

    // DETTAGLIO
    public function show(Order $order)
    {
        // Policy: view su Order (company match per operator)
        $this->authorize('view', $order);

        return view('orders.show', compact('order'));
    }

    // CAMBIO STATO
    public function updateStatus(Request $req, Order $order)
    {
        // Policy: update
        $this->authorize('update', $order);

        $validated = $req->validate([
            'status' => 'required|in:received,confirmed,processing,completed,cancelled',
        ]);

        $order->status = OrderStatus::from($validated['status']);
        $order->save();

        return back()->with('ok','Stato aggiornato');
    }

    // CREAZIONE MANUALE (es. da backoffice)
    public function store(Request $req)
    {
        // Policy: create su Order
        $this->authorize('create', Order::class);

        $validated = $req->validate([
            'company_id'     => 'required|exists:companies,id',
            'customer_phone' => 'required|string',
            'customer_name'  => 'nullable|string',
        ]);

        // Se operator, forza la sua company
        if (auth()->user()->isOperator()) {
            $validated['company_id'] = auth()->user()->company_id;
        }

        $order = Order::create(array_merge($validated, [
            'message_sid' => 'manual-'.uniqid(),
            'raw_text'    => '',
            'ai_payload'  => [],
            'status'      => OrderStatus::received,
        ]));

        return redirect()->route('orders.show', $order)->with('ok','Ordine creato');
    }
}
