<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class QuoteController extends Controller
{
    /**
     * LIST QUOTES
     */
    public function index()
    {
        $quotes = Quote::with('contract')->orderBy('id', 'desc')->get();
        return response()->json($quotes);
    }

    /**
     * CREATE QUOTE
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'contract_id' => 'required|exists:contacts,id',
            'title' => 'nullable|string',
            'currency' => 'required|string',
            'date' => 'required|date',
        ]);

        $quote = Quote::create([
            'contract_id' => $validated['contract_id'],
            'title' => $validated['title'],
            'currency' => $validated['currency'],
            'date' => $validated['date'],
            'user_id' => auth()->id(),
        ]);

        // Create empty child sections
        $quote->address()->create([]);
        $quote->conditions()->create([]);
        $quote->settings()->create([]);

        return response()->json([
            'message' => 'Quote created successfully',
            'quote' => $quote
        ]);
    }

    /**
     * SHOW SINGLE QUOTE
     */
    public function show($id)
    {
        return Quote::with([
            'items',
            'address',
            'conditions',
            'settings',
            'contract'
        ])->findOrFail($id);
    }

    /**
     * UPDATE ITEMS
     */
    public function updateItems(Request $request, $id)
    {
        $quote = Quote::findOrFail($id);
        $quote->items()->delete();

        foreach ($request->items as $item) {
            $quote->items()->create($item);
        }

        return response()->json(['message' => 'Items updated successfully']);
    }

    /**
     * UPDATE ADDRESS
     */
    public function updateAddress(Request $request, $id)
    {
        $quote = Quote::findOrFail($id);
        $quote->address()->update($request->all());

        return response()->json(['message' => 'Address updated']);
    }

    /**
     * UPDATE CONDITIONS
     */
    public function updateConditions(Request $request, $id)
    {
        $quote = Quote::findOrFail($id);
        $quote->conditions()->update($request->all());

        return response()->json(['message' => 'Conditions updated']);
    }

    /**
     * UPDATE SETTINGS
     */
    public function updateSettings(Request $request, $id)
    {
        $quote = Quote::findOrFail($id);
        $quote->settings()->update($request->all());

        return response()->json(['message' => 'Settings updated']);
    }

    /**
     * DELETE QUOTE
     */
    public function destroy($id)
    {
        $quote = Quote::findOrFail($id);

        // Delete all related data
        $quote->items()->delete();
        $quote->address()->delete();
        $quote->conditions()->delete();
        $quote->settings()->delete();

        $quote->delete();

        return response()->json(['message' => 'Quote deleted successfully']);
    }

    /**
     * DOWNLOAD QUOTE PDF
     */
    public function downloadPDF($id)
    {
        $quote = Quote::with([
            'items',
            'address',
            'conditions',
            'settings',
            'contract'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.quote', compact('quote'));
        return $pdf->download("quote_{$quote->id}.pdf");
    }
}
