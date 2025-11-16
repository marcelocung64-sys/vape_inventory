<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RoleManagementController extends Controller
{
    /**
     * Show create account form
     */
    public function createAccountForm()
    {
        $stores = Store::where('is_active', true)->get();
        
        return view('role.create-account', [
            'stores' => $stores,
        ]);
    }

    /**
     * Create new account
     */
    public function createAccount(Request $request)
    {
        $request->validate([
            'role_level' => 'required|integer|in:2,3,4',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'phone' => [
                Rule::requiredIf($request->role_level == 4),
                'nullable',
                'string',
            ],
            'assigned_stores' => [
                Rule::requiredIf(in_array($request->role_level, [2, 3])),
                'nullable',
                'array',
            ],
            'assigned_stores.*' => 'exists:stores,id',
            'can_view_report' => 'boolean',
        ]);

        $userData = [
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role_level' => $request->role_level,
            'can_delete' => in_array($request->role_level, [1, 2]),
            'can_view_report' => $request->boolean('can_view_report') && $request->role_level == 2,
            'can_create_member' => false,
            'can_create_promo' => in_array($request->role_level, [1, 2]),
        ];

        if ($request->phone) {
            $userData['phone'] = $request->phone;
        }

        if (in_array($request->role_level, [2, 3]) && $request->assigned_stores) {
            $userData['assigned_stores'] = $request->assigned_stores;
        }

        User::create($userData);

        return redirect()->route('inventory.dashboard')
            ->with('success', 'Account created successfully!');
    }
}

