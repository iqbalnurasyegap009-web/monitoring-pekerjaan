<?php

namespace App\Http\Controllers;

use App\Models\PushToken;
use Illuminate\Http\Request;

class PushTokenController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'token'  => 'required|string|max:2048',
            'device' => 'nullable|string|max:255',
        ]);

        $user = $request->user(); // auth()->user()

        $token  = trim($validated['token']);
        $device = $validated['device'] ?? substr((string) $request->userAgent(), 0, 255);

        // Token unik. Kalau token sudah ada, pindahkan ke user ini (misal device ganti akun).
        $row = PushToken::where('token', $token)->first();

        if ($row) {
            $row->update([
                'user_id' => $user->id,
                'device'  => $device,
            ]);

            return response()->json([
                'ok'     => true,
                'status' => 'updated',
            ]);
        }

        PushToken::create([
            'user_id' => $user->id,
            'token'   => $token,
            'device'  => $device,
        ]);

        return response()->json([
            'ok'     => true,
            'status' => 'created',
        ], 201);
    }

    public function destroy(Request $request)
    {
        $token = $request->input('token', $request->query('token'));

        $request->merge(['token' => $token]);
        $validated = $request->validate([
            'token' => 'required|string|max:2048',
        ]);

        $user  = $request->user();
        $token = trim($validated['token']);

        $deleted = PushToken::where('user_id', $user->id)
            ->where('token', $token)
            ->delete();

        return response()->json([
            'ok'      => true,
            'status'  => $deleted ? 'deleted' : 'not_found',
        ]);
    }
}
