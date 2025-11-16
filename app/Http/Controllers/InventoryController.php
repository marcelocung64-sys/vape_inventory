<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Show inventory dashboard
     */
    public function dashboard()
    {
        $user = auth()->user();
        $stores = Store::where('is_active', true)->get();
        
        return view('inventory.dashboard', [
            'user' => $user,
            'stores' => $stores,
        ]);
    }
}

