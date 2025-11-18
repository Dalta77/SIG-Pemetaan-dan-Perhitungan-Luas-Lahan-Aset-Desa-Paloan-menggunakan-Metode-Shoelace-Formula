<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAset = Asset::count();
        $totalUser = User::count();
        $totalTanah = Asset::where('kategori', 'area')->count(); 
        $totalBangunan = Asset::where('kategori', 'bangunan')->count();
        $totalJalan = Asset::where('kategori', 'jalan')->count();

        $assets = Asset::with('assetable')->get();

        return view('admin.dashboard', compact(
            'assets',
            'totalAset',
            'totalUser',
            'totalTanah',
            'totalBangunan',
            'totalJalan'
        ));
    }
}
