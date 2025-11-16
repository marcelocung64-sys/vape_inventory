<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Show member dashboard
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        // For now, just show basic member dashboard
        // Points system can be added later
        return view('member.dashboard', [
            'user' => $user,
        ]);
    }
}

