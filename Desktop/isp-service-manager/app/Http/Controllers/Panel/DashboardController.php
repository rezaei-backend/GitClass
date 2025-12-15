<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CustomerRequest;
use App\Models\Service;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('panel.dashboard.index', [
            'requestsCount' => CustomerRequest::count(),
            'newRequestsCount' => CustomerRequest::where('status', 'new')->count(),
            'servicesCount' => Service::count(),
            'activeServicesCount' => Service::where('is_active', true)->count(),
        ]);
    }
}
