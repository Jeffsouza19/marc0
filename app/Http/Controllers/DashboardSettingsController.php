<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardSettingsController extends Controller
{
    public function saveWidgets(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'widgets' => 'required|array|max:6',
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->update([
            'dashboard_widgets' => $request->widgets,
        ]);

        return response()->json(['status' => 'success']);
    }
}
