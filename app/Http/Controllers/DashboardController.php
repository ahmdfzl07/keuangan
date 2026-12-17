<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnvelopeFilterRequest;
use App\Models\Envelope;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(EnvelopeFilterRequest $request): View
    {
        $filters = $request->validated();
        $query = Envelope::query()->applyFilters($filters);

        return view('admin.dashboard', [
            'total' => (clone $query)->sum('amount'),
            'guestCount' => (clone $query)->count(),
            'filters' => $filters,
            'envelopes' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }
}
