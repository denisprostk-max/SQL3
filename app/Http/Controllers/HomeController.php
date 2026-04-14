<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'equipmentCount' => Equipment::count(),
            'softwareCount' => 0,
            'officeDeviceCount' => 0,
        ]);
    }
}
