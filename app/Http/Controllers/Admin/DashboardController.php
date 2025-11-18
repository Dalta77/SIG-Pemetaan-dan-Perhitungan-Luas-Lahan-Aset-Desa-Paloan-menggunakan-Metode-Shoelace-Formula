<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik status aset
        $totalAssets  = Asset::count();
        $activeAssets = Asset::where('status', 'aktif')->count();
        $draftAssets  = Asset::where('status', 'draft')->count();
        $waitingAppr  = Asset::where('status', 'menunggu')->count();

        // Statistik per kategori
        $countArea     = Asset::where('kategori', 'area')->count();
        $countBangunan = Asset::where('kategori', 'bangunan')->count();
        $countJalan    = Asset::where('kategori', 'jalan')->count();

        // Aset terbaru (pakai relasi untuk edit link di tabel)
        $latestAssets = Asset::with(['area', 'bangunan', 'jalan'])
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'totalAssets',
            'activeAssets',
            'draftAssets',
            'waitingAppr',
            'countArea',
            'countBangunan',
            'countJalan',
            'latestAssets'
        ));
    }
}
