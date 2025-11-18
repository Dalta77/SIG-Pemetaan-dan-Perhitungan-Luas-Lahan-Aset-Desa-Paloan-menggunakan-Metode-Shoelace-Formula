<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Area;
use App\Models\Bangunan;
use App\Models\Jalan;

class WelcomeController extends Controller
{
    public function index()
    {
        
        $activeAssets = Asset::where('status', 'aktif')->get();

        $bangunans = [];
        $areas     = [];
        $jalans    = [];

        foreach ($activeAssets as $asset) {

            // ====== BANGUNAN (POINT) ======
            if ($asset->kategori === 'bangunan') {
                $b = Bangunan::where('asset_id', $asset->id)->first();
                if (!$b) continue;

                $bangunans[] = [
                    'id'     => $asset->id,
                    'name'   => $asset->nama,
                    'alamat' => $b->alamat_bangunan ?? '-',                 // ✅ pakai alamat_bangunan
                    'lat'    => $b->latitude !== null ? (float) $b->latitude : null, // ✅ pakai latitude
                    'lng'    => $b->longitude !== null ? (float) $b->longitude : null, // ✅ pakai longitude
                    'foto'   => $b->foto_aset
                        ? asset('storage/' . ltrim($b->foto_aset, '/'))
                        : null,
                ];
            }

            // ====== AREA (POLYGON) ======
            if ($asset->kategori === 'area') {
                $a = Area::where('asset_id', $asset->id)->first();
                if (!$a) continue;

                $rawCoords = json_decode($a->coordinates ?? '[]', true) ?: [];

                $coordsNorm = [];
                foreach ($rawCoords as $c) {
                    if (isset($c['lat'], $c['lng'])) {
                        $coordsNorm[] = [(float) $c['lat'], (float) $c['lng']];
                    } elseif (is_array($c) && count($c) === 2) {
                        $coordsNorm[] = [(float) $c[0], (float) $c[1]];
                    }
                }

                $areas[] = [
                    'id'     => $asset->id,
                    'nama'   => $asset->nama,
                    'alamat' => $a->alamat ?? '-',
                    'coords' => $coordsNorm,
                    'luas'   => $a->luas ?? 0,
                    'foto'   => $a->foto_aset
                        ? asset('storage/' . ltrim($a->foto_aset, '/'))
                        : null,
                ];
            }

            // ====== JALAN (POLYLINE) ======
            if ($asset->kategori === 'jalan') {
                $j = Jalan::where('asset_id', $asset->id)->first();
                if (!$j) continue;

                $rawCoords = json_decode($j->coordinates ?? '[]', true) ?: [];

                $coordsNorm = [];
                foreach ($rawCoords as $c) {
                    if (isset($c['lat'], $c['lng'])) {
                        $coordsNorm[] = [(float) $c['lat'], (float) $c['lng']];
                    } elseif (is_array($c) && count($c) === 2) {
                        $coordsNorm[] = [(float) $c[0], (float) $c[1]];
                    }
                }

                $jalans[] = [
                    'id'      => $asset->id,
                    'nama'    => $asset->nama,
                    'coords'  => $coordsNorm,
                    'panjang' => $j->panjang ?? 0,
                    'foto'    => $j->foto_aset
                        ? asset('storage/' . ltrim($j->foto_aset, '/'))
                        : null,
                ];
            }
        }

        // ======================
        // HITUNG CENTER PETA
        // ======================
        $centerLat = 0.33329380140714715; // fallback: kantor desa
        $centerLng = 109.62977110906051;

        if (count($bangunans) > 0) {
            $latList = array_column($bangunans, 'lat');
            $lngList = array_column($bangunans, 'lng');

            // buang null saja, nilai 0 tetap dihitung
            $latList = array_filter($latList, fn($v) => $v !== null);
            $lngList = array_filter($lngList, fn($v) => $v !== null);

            if (count($latList)) {
                $centerLat = array_sum($latList) / count($latList);
            }
            if (count($lngList)) {
                $centerLng = array_sum($lngList) / count($lngList);
            }
        } elseif (count($areas) > 0) {
            $coords = $areas[0]['coords'] ?? [];

            if (count($coords) > 0) {
                $latList = array_column($coords, 0);
                $lngList = array_column($coords, 1);

                $centerLat = array_sum($latList) / count($latList);
                $centerLng = array_sum($lngList) / count($lngList);
            }
        }


        $items = Asset::where('status', 'aktif')
            ->latest()
            ->paginate(10);

        return view('welcome', [
            'bangunans' => $bangunans,
            'areas'     => $areas,
            'jalans'    => $jalans,

            'points'    => $bangunans,
            'polygons'  => $areas,
            'polylines' => $jalans,

            'items'     => $items,
            'centerLat' => $centerLat,
            'centerLng' => $centerLng,
        ]);
    }
}
