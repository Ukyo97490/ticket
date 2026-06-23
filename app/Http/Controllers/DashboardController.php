<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with(['event', 'tickets'])
            ->where('status', 'paid')
            ->paginate(10);

        return view('dashboard.index', compact('orders'));
    }
}
