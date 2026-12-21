<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ShurjopayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $inputs = $request->except(['_token', '_method']);

        foreach ($inputs as $key => $value) {
            $group = str_starts_with($key, 'shurjopay') ? 'shurjopay' : 'general';
            Setting::set($key, (string) ($value ?? ''), $group);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Store and shurjoPay settings updated successfully.');
    }

    /**
     * Test credentials against live / sandbox shurjoPay API.
     */
    public function testShurjopayConnection(Request $request, ShurjopayService $shurjopayService): JsonResponse|RedirectResponse
    {
        // If credentials were provided in the test request, temporarily update/cache them or test directly
        $username = $request->input('shurjopay_username');
        $password = $request->input('shurjopay_password');
        $environment = $request->input('shurjopay_environment', 'sandbox');
        $serverUrl = $request->input('shurjopay_server_url');

        if ($username && $password) {
            Setting::set('shurjopay_username', $username, 'shurjopay');
            Setting::set('shurjopay_password', $password, 'shurjopay');
            Setting::set('shurjopay_environment', $environment, 'shurjopay');
            if ($serverUrl) {
                Setting::set('shurjopay_server_url', $serverUrl, 'shurjopay');
            }
            // re-instantiate service to pick up newly saved credentials
            $shurjopayService = new ShurjopayService;
        }

        $result = $shurjopayService->testConnection();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return redirect()->route('admin.settings.index')
                ->with('success', $result['message']);
        }

        return redirect()->route('admin.settings.index')
            ->with('error', $result['message']);
    }
}
