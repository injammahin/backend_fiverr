<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller

{
    public function index()
    {
        return Order::with('contract')->get();
    }

    // ------------------------------------------------------
    // CREATE ORDER
    // ------------------------------------------------------
   public function create(Request $request)
{
    $validated = $request->validate([
        'contract_id' => 'required|exists:contacts,id',
        'title' => 'nullable|string',
        'date' => 'required|date',
        'currency' => 'required|string',
    ]);

    // Generate next order number: OR-00001, OR-00002, ...
    $lastOrder = Order::orderBy('id', 'desc')->first();
    $nextNumber = 'OR-' . str_pad(($lastOrder?->id ?? 0) + 1, 5, '0', STR_PAD_LEFT);

    $order = Order::create([
        // 'order_number' => $nextNumber,
        'contract_id' => $validated['contract_id'],
        'user_id' => auth()->id(),
        'title' => $validated['title'],
        'date' => $validated['date'],
        'currency' => $validated['currency'],
        'status' => 'draft'
    ]);

    // Create empty linked tables
    $order->address()->create([]);
    $order->conditions()->create([]);
    $order->settings()->create([]);
    $order->texts()->create([]);


    return response()->json([
        'message' => 'Order created successfully',
        'order' => $order
    ]);
}

    // ------------------------------------------------------
    // LOAD ORDER WITH ALL DATA
    // ------------------------------------------------------
    public function show($id)
    {
        return Order::with([
            'address',
            'conditions',
            'settings',
            'items',
            'contract',
            'partialInvoices',
            'texts',
        ])->findOrFail($id);
    }

    // ------------------------------------------------------
    // UPDATE ADDRESS
    // ------------------------------------------------------
    public function updateAddress(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->address()->update([
            'invoice_address' => $request->invoice_address,
            'delivery_address' => $request->delivery_address,
            'use_invoice_as_delivery' => $request->use_invoice_as_delivery,
        ]);

        return response()->json(['message' => 'Address updated']);
    }

    // ------------------------------------------------------
    // UPDATE CONDITIONS
    // ------------------------------------------------------
    public function updateConditions(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->conditions()->update($request->all());

        return response()->json(['message' => 'Conditions updated']);
    }

    // ------------------------------------------------------
    // UPDATE SETTINGS
    // ------------------------------------------------------
    public function updateSettings(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->settings()->update($request->all());

        return response()->json(['message' => 'Settings updated']);
    }

    // ------------------------------------------------------
    // UPDATE ITEMS
    // ------------------------------------------------------
    public function updateItems(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Delete all old items
        $order->items()->delete();

        // Add new items
        foreach ($request->items as $item) {
            $order->items()->create($item);
        }

        return response()->json(['message' => 'Items updated']);
    }
    public function updatePartialInvoices(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            "mode" => "required|in:percentage,absolute",
            "rows" => "required|array",
        ]);

        // Delete all old records
        $order->partialInvoices()->delete();

        // Insert new rows
        foreach ($request->rows as $row) {
            $order->partialInvoices()->create($row);
        }

        return response()->json(["message" => "Partial invoices updated"]);
    }
    public function updateTexts(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'title'     => 'nullable|string',
            'reference' => 'nullable|string',
            'header'    => 'nullable|string',
            'footer'    => 'nullable|string',
        ]);

        $order->texts()->updateOrCreate(
            ['order_id' => $order->id],
            $validated
        );

        return response()->json([
            'message' => 'Texts updated successfully'
        ]);
    }
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted']);
    }
    public function downloadPDF($id)
    {
        $order = Order::with([
            'contract',
            'items',
            'conditions',
            'texts',
            'settings',
            'address'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.order', compact('order'))
                ->setPaper('a4');

        return $pdf->download("Order-{$order->id}.pdf");
    }







}
