<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class TicketController extends Controller
{
    public function show(string $code)
    {
        $ticket = Ticket::with(['event', 'order'])
            ->where('code', $code)
            ->firstOrFail();

        return view('tickets.show', compact('ticket'));
    }
}
