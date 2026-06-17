<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'company_name' => Setting::getValue('company_name', 'Mela ERP India'),
            'address' => Setting::getValue('address', 'Jaipur, Rajasthan, India'),
            'contact_number' => Setting::getValue('contact_number', '+91 98765 43210'),
            'currency' => Setting::getValue('currency', 'INR'),
            'theme' => Setting::getValue('theme', 'dark'),
            'admin_upi_id' => Setting::getValue('admin_upi_id', 'melafest@upi'),
            'admin_mobile_number' => Setting::getValue('admin_mobile_number', '9876543210'),
        ];

        return view('setting.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'contact_number' => 'nullable|string|max:255',
            'currency' => 'required|string|max:10',
            'theme' => 'required|string|in:light,dark',
            'admin_upi_id' => 'required|string|max:255',
            'admin_mobile_number' => 'required|string|max:20',
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $request->validate([
                'logo' => 'image|mimes:jpeg,png,jpg,gif|max:4000',
            ]);
            $path = $request->file('logo')->store('uploads', 'public');
            Setting::setValue('logo', $path);
        }

        return redirect()->route('settings.index')->with('success', 'ERP Settings updated successfully.');
    }
}
