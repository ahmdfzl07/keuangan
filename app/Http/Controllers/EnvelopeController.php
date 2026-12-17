<?php

namespace App\Http\Controllers;

use App\Models\Envelope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnvelopeController extends Controller
{
    public function index(): View
    {
        return view('welcome');
    }

    public function store(Request $request): RedirectResponse
    {
        $isGift = $request->boolean('is_gift');
        $amount = $request->input('amount');

        if (! $isGift && is_string($amount) && preg_match('/\A\d{1,3}(?:\.\d{3})+\z/', $amount) === 1) {
            $request->merge(['amount' => str_replace('.', '', $amount)]);
        }

        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:120'],
            'guest_category' => ['required', Rule::in(array_keys(Envelope::CATEGORIES))],
            'is_gift' => ['nullable', 'boolean'],
            'amount' => [$isGift ? 'nullable' : 'required', 'integer', 'min:1', 'max:1000000000'],
        ]);

        $validated['is_gift'] = $isGift;
        $validated['amount'] = $isGift ? null : (int) $validated['amount'];

        Envelope::create($validated);

        return redirect()->route('home')->with('success', 'Terima kasih, catatan amplop berhasil disimpan.');
    }
}
