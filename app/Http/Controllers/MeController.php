<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MeController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'lastname' => ['required', 'string', 'max:120'],
        ]);

        $user->fill($validated);
        $user->save();

        return response()->json([
            'user' => $user->fresh(),
        ]);
    }

    /**
     * Cambiar contraseña del usuario autenticado.
     */
    public function changePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        $user->password = $validated['password'];
        $user->save();

        return response()->json(['message' => __('auth.password_changed')]);
    }

    /**
     * Borrar la cuenta del usuario y todos sus proyectos y relaciones.
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'password' => ['required', 'current_password'],
            'confirmation' => ['required', 'in:ELIMINAR MI CUENTA'],
        ], [
            'confirmation.in' => __('auth.validation.delete_account_confirmation'),
        ]);

        DB::transaction(function () use ($user) {
            // Revocar tokens de API (Sanctum) si existen
            DB::table('personal_access_tokens')
                ->where('tokenable_type', get_class($user))
                ->where('tokenable_id', $user->id)
                ->delete();

            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => __('auth.account_deleted')]);
    }
}
