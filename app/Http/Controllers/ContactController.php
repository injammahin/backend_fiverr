<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Get all active contacts
    public function index(Request $request, $tenantId = null)
    {
        $user = auth()->user();

        // --- ADMIN: see all contacts ---
        if ($user->role === 'admin') {
            return Contact::orderBy('id', 'desc')->get();
        }

        // --- TENANT ADMIN / TENANT USERS ---
        if ($user->role === 'tenant-admin' || $user->role === 'boss' || $user->role === 'accountant' || $user->role === 'assistant') {
            return Contact::where('tenant_id', $user->tenant_id)
                ->orderBy('id', 'desc')
                ->get();
        }

        // --- EMPLOYEE: can see only assigned tenant contacts ---
        if ($user->role === 'employee') {

            // Get all assigned tenant IDs correctly
            $tenantIds = $user->assignedTenants->pluck('id')->toArray();

            return Contact::whereIn('tenant_id', $tenantIds)
                ->orderBy('id', 'desc')
                ->get();
        }

        // default empty
        return [];
    }



    // Get archived contacts
    public function archived()
    {
        return Contact::where('archived', true)
                      ->orderBy('id', 'desc')
                      ->get();
    }

    public function unarchived()
    {
        return Contact::where('archived', false)
                    ->orderBy('id', 'desc')
                    ->get();
    }
    // Create
    public function store(Request $request)
    {
        $validated = $request->validate([
            "contactNo" => "required",
            "type" => "required",
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['tenant_id'] = auth()->user()->tenant_id;

        $contact = Contact::create($data);

        return response()->json([
            "message" => "Contact created successfully",
            "contact" => $contact
        ], 201);
    }

    // Show
    public function show($id)
    {
        return Contact::findOrFail($id);
    }

    // Update
    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->update($request->all());

        return response()->json([
            "message" => "Contact updated successfully",
            "contact" => $contact
        ]);
    }

    // Delete completely
    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();
        return response()->json(["message" => "Contact deleted"]);
    }

    // ARCHIVE
    public function archive($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->archived = true;
        $contact->save();

        return response()->json(["message" => "Contact archived"]);
    }

    // UNARCHIVE
    public function unarchive($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->archived = false;
        $contact->save();

        return response()->json(["message" => "Contact restored"]);
    }
}
