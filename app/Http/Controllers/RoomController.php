<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $query = Room::with(['owner', 'sector'])
            ->where('is_available', true);

        if ($request->filled('city')) {
            $city = trim($request->string('city')->toString());
            $query->where('city', 'like', "%{$city}%");
        }

        if ($request->filled('sector_id')) {
            $query->where('sector_id', $request->integer('sector_id'));
        }

        $rooms = $query->latest()->get();
        $sectors = Sector::orderBy('name')->get();
        $user = $request->user();

        return view('rooms.index', compact('rooms', 'sectors', 'user'));
    }

    public function create(): View
    {
        $sectors = Sector::orderBy('name')->get();

        return view('rooms.create', compact('sectors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'city' => ['required', 'string', 'max:120'],
            'district' => ['nullable', 'string', 'max:120'],
            'sector_id' => ['nullable', 'exists:sectors,id'],
            'monthly_price' => ['required', 'numeric', 'min:50', 'max:10000'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['is_available'] = $request->boolean('is_available', true);

        Room::create($validated);

        return redirect()->route('rooms.index')->with('status', 'Anuncio de habitación publicado correctamente.');
    }

    public function show(Request $request, Room $room): View
    {
        $room->load(['owner', 'sector', 'requests.tenant.sector']);
        $user = $request->user();

        $isSameSector = $user
            && $user->sector_id
            && $room->sector_id
            && (int) $user->sector_id === (int) $room->sector_id;

        $existingRequest = $user
            ? $room->requests->firstWhere('user_id', $user->id)
            : null;

        return view('rooms.show', compact('room', 'user', 'isSameSector', 'existingRequest'));
    }
}