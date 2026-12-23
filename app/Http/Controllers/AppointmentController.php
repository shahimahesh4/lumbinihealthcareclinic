<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /**
     * Display the public appointment request page.
     */
    public function create(): View
    {
        return view('appointments.create', [
            'siteSetting' => SiteSetting::query()->first(),
        ]);
    }
}
