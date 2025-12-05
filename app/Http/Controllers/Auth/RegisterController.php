<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        // Validate incoming form data
        $request->validate([
            'company'     => 'required|string|max:255',
            'username'    => 'required|string|max:100|unique:users,username',
            'legal_form'  => 'required|string',
            'country'     => 'required|string',
            'currency'    => 'required|string',
            'vat_status'  => 'required|string',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|min:6',
        ]);

        // Create new user
        $user = User::create([
            'company'    => $request->company,
            'username'   => $request->username, // <-- NEW FIELD
            'legal_form' => $request->legal_form,
            'country'    => $request->country,
            'currency'   => $request->currency,
            'vat_status' => $request->vat_status,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'User registered successfully',
            'user'    => $user,
        ], 201);
    }
}
