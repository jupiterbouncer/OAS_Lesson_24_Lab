<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ChirpController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('chirps.index', [
            'chirps' => Chirp::with('user')->latest()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        $user = $request->user() ?? User::first() ?? User::factory()->create(['name' => 'Default Staff']);

        $user->chirps()->create($validated);

        return redirect(route('chirps.index'));
    }

    /**
     * Show the form for editing the specified resource
     */
    public function edit(Chirp $chirp): View
    {
        $this->authorize('update', $chirp);
        
        return view('chirps.edit', [
            'chirp' => $chirp,
        ]);
    }

    /**
     * Updated the specified resource in storage
     */
    public function update(Request $request, Chirp $chirp)
    {
        $this->authorize('update', $chirp);

        // validate incoming data
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        // update chirp record in database
        $chirp->update($validated);

        // redirect
        return redirect(route('chirps.index'));
    }

    public function destroy(Chirp $chirp): RedirectResponse
    {
        $this->authorize('delete', $chirp);

        $chirp->delete();

        return redirect(route('chirps.index'));
    }
}