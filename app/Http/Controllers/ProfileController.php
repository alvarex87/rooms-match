<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $sectors = Sector::orderBy('name')->get();

        return view('profile.edit', compact('user', 'sectors'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sector_id' => ['nullable', 'exists:sectors,id'],
            'city' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($user->role === 'inquilino' && empty($validated['sector_id'])) {
            return back()
                ->withErrors(['sector_id' => 'El sector profesional es obligatorio para perfiles de inquilino.'])
                ->withInput();
        }

        $user->update($validated);

        return redirect()->route('profile.edit')->with('status', 'Perfil actualizado correctamente.');
    }
}