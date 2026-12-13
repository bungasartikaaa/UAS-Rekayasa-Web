<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Talent;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCampaign = Campaign::count();

        $totalBiaya = Campaign::sum('biaya');
        $totalTalent = Talent::count();
        $campaignAktif = Campaign::where('status', 'Aktif')->count();

        return view('admin.dashboard', compact(
            'totalCampaign',
            'totalBiaya',
            'totalTalent',
            'campaignAktif'
        ));
    }
}
