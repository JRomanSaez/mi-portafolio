<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MeController extends Controller
{
    //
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
}
