<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function index()
    {
        return Receipt::where('tenant_id', auth()->user()->tenant_id)
                      ->orderBy('id','desc')
                      ->get();
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => "required|file|max:5000"
        ]);

        $path = $request->file('file')->store("receipts", "public");

        $receipt = Receipt::create([
            'tenant_id' => auth()->user()->tenant_id,
            'uploaded_by' => auth()->id(),
            'file_path' => $path,
            'status' => "pending"
        ]);

        return response()->json([
            "message" => "Receipt uploaded",
            "receipt" => $receipt
        ]);
    }
}
