<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard');
    }

    /** Data JSON yang diambil dashboard setiap beberapa detik. */
    public function data(Request $request): JsonResponse
    {
        $devices = $request->user()->devices()->with('latestReading')->orderBy('id')->get();

        $alerts = $this->userAlerts($request)->where('status', 'active')->with('device')->latest()->get();

        return response()->json([
            'devices' => $devices->map(fn (Device $d) => [
                'name' => $d->name,
                'location' => $d->location,
                'online' => $d->isOnline(),
                'temperature' => $d->latestReading?->temperature,
                'distance_cm' => $d->latestReading?->distance_cm,
                'temp_threshold' => $d->temp_threshold,
                'motion_armed' => $d->motion_armed,
                'last_seen' => $d->last_seen_at?->locale('id')->diffForHumans(),
                'history' => $d->readings()->latest('id')->limit(30)->pluck('temperature')->reverse()->values(),
            ]),
            'alerts' => $alerts->map(fn (Alert $a) => [
                'id' => $a->id,
                'type' => $a->type,
                'title' => $a->title(),
                'detail' => $a->detail(),
                'location' => $a->device->location,
                'time' => $a->created_at->timezone(config('app.display_timezone'))->format('H:i'),
            ]),
        ]);
    }

    public function history(Request $request): View
    {
        return view('history', [
            'alerts' => $this->userAlerts($request)->with('device')->latest()->paginate(20),
        ]);
    }

    public function resolve(Request $request, int $alert): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['status' => 'required|in:safe,handled']);

        $this->userAlerts($request)->where('status', 'active')->findOrFail($alert)
            ->update($data + ['resolved_at' => now()]);

        return $request->expectsJson() ? response()->json(['ok' => true]) : back();
    }

    private function userAlerts(Request $request)
    {
        return Alert::whereIn('device_id', $request->user()->devices()->select('id'));
    }
}
