<?php

namespace App\Http\Controllers;

use App\Models\NotificationPreference;
use App\Models\PlatformConnection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $tenantId = Auth::user()->tenant?->id;

        $platformConnections = PlatformConnection::where('tenant_id', $tenantId)
            ->with('platform')
            ->get();

        $notificationPreferences = NotificationPreference::where('tenant_id', $tenantId)
            ->where('user_id', Auth::id())
            ->get()
            ->groupBy('event_type');

        $user = Auth::user();

        return view('livereply.settings.index', compact(
            'platformConnections', 'notificationPreferences', 'user'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ]);

        $user = Auth::user();
        if ($validated['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        $user->update($validated);

        return redirect()->route('settings.index')->with('success', 'Profile updated successfully.');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $tenantId = Auth::user()->tenant?->id;
        $userId = Auth::id();

        $validated = $request->validate([
            'preferences' => ['array'],
            'preferences.*.event_type' => ['required', 'string'],
            'preferences.*.channel' => ['required', 'string', 'in:email,dashboard,sms'],
            'preferences.*.is_active' => ['boolean'],
        ]);

        NotificationPreference::where('tenant_id', $tenantId)->where('user_id', $userId)->delete();

        foreach ($validated['preferences'] ?? [] as $pref) {
            NotificationPreference::create([
                'tenant_id' => $tenantId,
                'user_id' => $userId,
                'event_type' => $pref['event_type'],
                'channel' => $pref['channel'],
                'is_active' => $pref['is_active'] ?? true,
            ]);
        }

        return redirect()->route('settings.index')->with('success', 'Notification preferences updated.');
    }

    public function disconnectPlatform(PlatformConnection $connection): RedirectResponse
    {
        $tenantId = Auth::user()->tenant?->id;
        abort_if($connection->tenant_id !== $tenantId, 403);

        $connection->delete();

        return redirect()->route('settings.index')->with('success', 'Platform disconnected successfully.');
    }
}
