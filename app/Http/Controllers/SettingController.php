<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Load all settings into an associative array for easy use in the view
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('integrations.index', compact('settings'));
    }

    // Secret fields are rendered blank in the form (never echoed back into the page
    // source); submitting them empty means "leave unchanged", not "clear it".
    protected array $secretKeys = ['mail_password', 'twilio_auth_token', 'meta_whatsapp_token', 'fast2sms_api_key'];

    public function update(Request $request)
    {
        $request->validate([
            'sms_driver' => 'sometimes|required|in:twilio,fast2sms',
            'fast2sms_api_key' => 'nullable|string|max:512',
            'fast2sms_sender_id' => 'nullable|string|max:20',
        ]);
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            if (in_array($key, $this->secretKeys) && ($value === '' || $value === null)) {
                continue;
            }

            // Check if boolean logic applies based on the key name
            $type = 'string';
            if (str_contains($key, 'simulate') || str_contains($key, 'active')) {
                $type = 'boolean';
                $value = $value ? '1' : '0';
            }

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type]
            );
        }

        // For boolean toggles that might be absent from request when unchecked:
        $expectedBooleans = [
            'email_simulate', 'sms_simulate', 'whatsapp_simulate',
            'sms_active', 'whatsapp_active', 'admin_digest_whatsapp_enabled'
        ];
        foreach ($expectedBooleans as $boolKey) {
            if (!$request->has($boolKey)) {
                Setting::updateOrCreate(
                    ['key' => $boolKey],
                    ['value' => '0', 'type' => 'boolean']
                );
            }
        }

        return redirect()->route('integrations.index')->with('success', 'Integrations settings saved successfully.');
    }
}
