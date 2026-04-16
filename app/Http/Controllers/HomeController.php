<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\View\View;
use App\Models\Asset;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'equipmentCount' => Asset::where('type', 'equipment')->count(),
            'softwareCount' => Asset::where('type', 'software')->count(),
            'officeCount' => Asset::where('type', 'office_device')->count(),
        ]);
    }
}
