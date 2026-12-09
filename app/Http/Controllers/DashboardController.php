<?php

namespace App\Http\Controllers;

use App\Models\Envelope;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'total' => Envelope::sum('amount'),
            'guestCount' => Envelope::count(),
            'envelopes' => Envelope::latest()->paginate(15),
        ]);
    }
}
