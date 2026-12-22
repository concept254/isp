<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Support\Site;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public const FIELDS = [
        'Company' => [
            'site_name' => ['Site name', 'text'], 'tagline' => ['Tagline', 'text'], 'about_short' => ['Short about (footer)', 'textarea'],
        ],
        'Contact' => [
            'phone' => ['Phone', 'text'], 'whatsapp' => ['WhatsApp number (digits, with country code e.g. 27835079750)', 'text'],
            'email' => ['Public email', 'text'], 'admin_email' => ['Admin email (orders, tickets and enquiries are sent here)', 'text'],
            'address' => ['Address', 'text'], 'hours' => ['Business hours', 'text'],
        ],
        'Social media' => [
            'facebook' => ['Facebook URL', 'text'], 'twitter' => ['X / Twitter URL', 'text'], 'instagram' => ['Instagram URL', 'text'],
            'youtube' => ['YouTube URL', 'text'], 'linkedin' => ['LinkedIn URL', 'text'],
        ],
        'Shop & accounts' => [
            'currency' => ['Default currency symbol', 'text'],
            'mzn_per_zar' => ['Indicative exchange rate: how many MZN (meticais) for 1 ZAR (rand). Used only for the converted price shown under products', 'text'],
            'require_admin_approval' => ['New client accounts need admin activation after email verification (1 = yes, 0 = no)', 'text'],
        ],
    ];

    public function edit()
    {
        return view('admin.settings', ['groups' => self::FIELDS, 'values' => Site::all()]);
    }

    public function update(Request $request)
    {
        foreach (self::FIELDS as $group) {
            foreach (array_keys($group) as $key) {
                Setting::updateOrCreate(['key' => $key], ['value' => (string) $request->input($key, '')]);
            }
        }
        Site::forget();
        ActivityLog::record('settings.updated', 'Site settings saved');

        return back()->with('success', 'Settings saved.');
    }
}
