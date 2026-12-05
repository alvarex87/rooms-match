<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomRequestController extends Controller
{
    public function store(Request $request, Room $room): RedirectResponse
    {
        $user = $request->user();

        if (! $user || $user->role !== 'inquilino') {
            abort(403, 'Solo los perfiles de inquilino pueden enviar solicitudes de habitación.');
        }

        if ((int) $room->user_id === (int) $user->id) {
            return back()->withErrors(['message' => 'No puedes solicitar tu propia habitación.']);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $alreadyExists = RoomRequest::where('room_id', $room->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyExists) {
            return back()->withErrors(['message' => 'Ya has enviado una solicitud para esta habitación.']);
        }

        RoomRequest::create([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'message' => $validated['message'],
            'status' => 'pendiente',
        ]);

        return back()->with('status', 'Solicitud enviada al propietario. ¡Mucha suerte con el match!');
    }

    public function updateStatus(Request $request, RoomRequest $roomRequest): RedirectResponse
    {
        $user = $request->user();
        $roomRequest->load('room');

        if (! $user || ($user->role !== 'administrador' && (int) $roomRequest->room->user_id !== (int) $user->id)) {
            abort(403, 'No tienes permisos para gestionar esta solicitud.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['aceptada', 'rechazada'])],
        ]);

        $roomRequest->update([
            'status' => $validated['status'],
        ]);

        return back()->with('status', 'Estado de la solicitud actualizado a: ' . $validated['status'] . '.');
    }
}