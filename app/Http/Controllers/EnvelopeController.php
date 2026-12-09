<?php

namespace App\Http\Controllers;

use App\Models\Envelope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnvelopeController extends Controller
{
    public function index(): View
    {
        return view('welcome');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
        ]);

        Envelope::create($validated);

        return redirect()->route('home')->with('success', 'Terima kasih, catatan amplop berhasil disimpan.');
    }
}
