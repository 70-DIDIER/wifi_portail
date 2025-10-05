<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class CaptiveController extends Controller
{
    public function landing(Request $request)
    {
        return view('captive.landing');
    }

    public function packages(Request $request)
    {
        $packages = Package::query()->where('is_active', true)->orderBy('price_fcfa')->get();
        $clientMac = $request->input('mac') ?? $request->header('X-Client-MAC');
        $clientIp = $request->ip();

        return view('captive.packages', [
            'packages' => $packages,
            'clientMac' => $clientMac,
            'clientIp' => $clientIp,
        ]);
    }
}


