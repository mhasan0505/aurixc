<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    protected string $defaultTradeLicense = '695523190027';

    protected string $defaultAddress = 'Kazipur Diyar ( Trimohoni Bazar) Boiddo Belgoriya, Noldanga, Nator.';

    protected string $defaultPhone = '01328878724';

    protected string $defaultEmail = 'support@zahidtelecom.com';

    public function about(): View
    {
        $tradeLicense = Setting::get('trade_license_no', $this->defaultTradeLicense);
        $storeAddress = Setting::get('store_address', $this->defaultAddress);
        $storePhone = Setting::get('store_phone', $this->defaultPhone);
        $storeEmail = Setting::get('store_email', $this->defaultEmail);

        return view('front.pages.about', compact('tradeLicense', 'storeAddress', 'storePhone', 'storeEmail'));
    }

    public function contact(): View
    {
        $storeAddress = Setting::get('store_address', $this->defaultAddress);
        $storePhone = Setting::get('store_phone', $this->defaultPhone);
        $storeEmail = Setting::get('store_email', $this->defaultEmail);
        $tradeLicense = Setting::get('trade_license_no', $this->defaultTradeLicense);

        return view('front.pages.contact', compact('storeAddress', 'storePhone', 'storeEmail', 'tradeLicense'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('success', 'Thank you for contacting Zahid Telecom & Stationary support. Our team will get back to you promptly.');
    }

    public function privacy(): View
    {
        $tradeLicense = Setting::get('trade_license_no', $this->defaultTradeLicense);
        $storeAddress = Setting::get('store_address', $this->defaultAddress);
        $storePhone = Setting::get('store_phone', $this->defaultPhone);
        $storeEmail = Setting::get('store_email', $this->defaultEmail);

        return view('front.pages.privacy', compact('tradeLicense', 'storeAddress', 'storePhone', 'storeEmail'));
    }

    public function terms(): View
    {
        $tradeLicense = Setting::get('trade_license_no', $this->defaultTradeLicense);
        $storeAddress = Setting::get('store_address', $this->defaultAddress);
        $storePhone = Setting::get('store_phone', $this->defaultPhone);
        $storeEmail = Setting::get('store_email', $this->defaultEmail);

        return view('front.pages.terms', compact('tradeLicense', 'storeAddress', 'storePhone', 'storeEmail'));
    }

    public function refund(): View
    {
        $tradeLicense = Setting::get('trade_license_no', $this->defaultTradeLicense);
        $storeAddress = Setting::get('store_address', $this->defaultAddress);
        $storePhone = Setting::get('store_phone', $this->defaultPhone);
        $storeEmail = Setting::get('store_email', $this->defaultEmail);

        return view('front.pages.refund', compact('tradeLicense', 'storeAddress', 'storePhone', 'storeEmail'));
    }
}
