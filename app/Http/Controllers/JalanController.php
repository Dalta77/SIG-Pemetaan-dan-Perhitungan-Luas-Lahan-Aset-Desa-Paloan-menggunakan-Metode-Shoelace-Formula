<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Jalan;
use App\Models\Bangunan;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class JalanController extends Controller
{
    /**
     * Tampilkan daftar jalan + data polyline untuk peta.
     */

    public function index(Request $request)
    {
        // --- Data untuk MAP ---
        $points    = [];
        $polygons  = [];
        $polylines = [];

        // ===== 1) BANGUNAN -> MARKER (points) =====
        $bangunans = Bangunan::with('asset')->get();

        foreach ($bangunans as $b) {
            if (!$b->asset_id) {
                continue;
            }

            $points[] = [
                'asset_id' => $b->asset_id,
                'name'     => $b->name,
                'alamat'   => $b->alamat_bangunan ?? '-',
                'lat'      => (float) $b->latitude,
                'lng'      => (float) $b->longitude,
                'foto'     => $b->foto_aset
                    ? asset('storage/' . ltrim($b->foto_aset, '/'))
                    : null,
            ];
        }

        // ===== 2) AREA / TANAH -> POLYGON (polygons) =====
        $areas = Area::with('asset')->get();

        foreach ($areas as $area) {
            if (!$area->asset_id) {
                continue;
            }

            $coordsRaw = $area->coordinates ?? [];

            if (is_string($coordsRaw)) {
                $decoded   = json_decode($coordsRaw, true);
                $coordsArr = is_array($decoded) ? $decoded : [];
            } elseif (is_array($coordsRaw)) {
                $coordsArr = $coordsRaw;
            } else {
                $coordsArr = [];
            }

            // Normalisasi ke [lat, lng]
            $coordsNorm = [];
            foreach ($coordsArr as $c) {
                if (isset($c['lat'], $c['lng'])) {
                    $coordsNorm[] = [(float) $c['lat'], (float) $c['lng']];
                } elseif (is_array($c) && isset($c[0], $c[1])) {
                    $coordsNorm[] = [(float) $c[0], (float) $c[1]];
                }
            }

            $polygons[] = [
                'asset_id' => $area->asset_id,
                'id'       => $area->id,
                'asset'    => optional($area->asset)->nama, // <- perbaikan (sebelumnya $area->nama)
                'alamat'   => $area->alamat ?? '-',
                'coords'   => $coordsNorm,
                'luas'     => $area->luas ?? 0,
                'foto'     => $area->foto_aset
                    ? asset('storage/' . ltrim($area->foto_aset, '/'))
                    : null,
            ];
        }

        // ===== 3) JALAN -> POLYLINE (polylines) =====
        $jalans = Jalan::with('asset')->get();

        foreach ($jalans as $jalan) {
            if (!$jalan->asset_id) {
                continue;
            }

            $coordsRaw = $jalan->coordinates ?? [];

            if (is_string($coordsRaw)) {
                $decoded = json_decode($coordsRaw, true);
                $coords  = is_array($decoded) ? $decoded : [];
            } elseif (is_array($coordsRaw)) {
                $coords = $coordsRaw;
            } else {
                $coords = [];
            }

            // Normalisasi ke [lat, lng]
            $coordsNorm = [];
            foreach ($coords as $c) {
                if (isset($c['lat'], $c['lng'])) {
                    $coordsNorm[] = [(float) $c['lat'], (float) $c['lng']];
                } elseif (is_array($c) && isset($c[0], $c[1])) {
                    $coordsNorm[] = [(float) $c[0], (float) $c[1]];
                }
            }

            $polylines[] = [
                'asset_id' => $jalan->asset_id,
                'id'       => $jalan->id,
                'nama'     => $jalan->name, // <- perbaikan (sebelumnya $jalan->nama)
                'alamat'   => $jalan->alamat ?? '-',
                'coords'   => $coordsNorm,
                'panjang'  => $jalan->panjang ?? 0,
                'foto'     => $jalan->foto_jalan
                    ? Storage::url($jalan->foto_jalan)
                    : null,
                'asset'    => optional($jalan->asset)->nama,
            ];
        }

        // --- Data untuk TABEL aset (dengan SEARCH) ---
        $search = $request->input('q');

        $assetsQuery = Asset::query()->latest();

        if ($search) {
            $assetsQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('kategori', 'like', '%' . $search . '%')
                    ->orWhereHas('bangunan', function ($sub) use ($search) {
                        $sub->where('alamat_bangunan', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('area', function ($sub) use ($search) {
                        $sub->where('alamat', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('jalan', function ($sub) use ($search) {
                        $sub->where('alamat', 'like', '%' . $search . '%')
                            ->orWhere('name', 'like', '%' . $search . '%');
                    });
            });
        }

        // paginate + keep query string (?q=...)
        $items = $assetsQuery->paginate(10)->withQueryString();

        // --- Tentukan asset pertama yang punya geometri → untuk fokus peta ---
        // --- Tentukan asset pertama yang punya geometri → untuk fokus peta ---
        $geoAssetIds = collect()
            ->merge($bangunans->pluck('asset_id'))
            ->merge($areas->pluck('asset_id'))
            ->merge($jalans->pluck('asset_id'))
            ->filter()
            ->unique()
            ->values();

        // Ubah ke array biasa supaya intelephense nggak protes
        $geoIdsArray = $geoAssetIds->all();

        $focusedAssetId = null;

        if ($search && $items->count()) {
            /** @var \App\Models\Asset $asset */
            foreach ($items as $asset) {
                if (in_array($asset->id, $geoIdsArray, true)) {
                    $focusedAssetId = $asset->id;
                    break;
                }
            }
        }


        return view('admin.assets.index', [
            'items'          => $items,
            'points'         => $points,
            'polygons'       => $polygons,
            'polylines'      => $polylines,
            'focusedAssetId' => $focusedAssetId,
        ]);
    }




    /**
     * Form tambah jalan.
     */
    public function create()
    {
        return view('admin.jalans.create');
    }

    /**
     * Simpan jalan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'alamat'      => 'nullable|string',
            'coordinates' => 'required|json',
            'foto_jalan'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coords = json_decode($request->coordinates, true);

        if (!is_array($coords) || count($coords) < 2) {
            return back()
                ->withErrors(['coordinates' => 'Minimal 2 titik diperlukan untuk membentuk jalan.'])
                ->withInput();
        }

        $panjang = $this->hitungPanjang($coords);

        $fotoPath = $request->hasFile('foto_jalan')
            ? $request->file('foto_jalan')->store('jalans', 'public')
            : null;

        // 1) Buat asset dulu
        $asset = Asset::create([
            'nama'       => $request->name,
            'kategori'   => 'jalan',
            'status'     => 'draft',
            'created_by' => Auth::id(),
        ]);

        // 2) Simpan data jalan
        Jalan::create([
            'asset_id'    => $asset->id, // pastikan kolom asset_id ada di tabel jalans
            'name'        => $request->name,
            'alamat'      => $request->alamat,
            'coordinates' => json_encode($coords),
            'foto_jalan'  => $fotoPath,
            'panjang'     => $panjang,
        ]);

        return redirect()
            ->route('admin.jalans.index')
            ->with('status', 'Data jalan berhasil ditambahkan.');
    }

    /**
     * Form edit jalan.
     */
    public function edit(Jalan $jalan)
    {
        $coordsRaw = $jalan->coordinates;

        if (is_string($coordsRaw)) {
            $decoded = json_decode($coordsRaw, true);
            $coords = is_array($decoded) ? $decoded : [];
        } elseif (is_array($coordsRaw)) {
            $coords = $coordsRaw;
        } else {
            $coords = [];
        }

        $coordsJson = json_encode($coords);

        return view('admin.jalans.edit', [
            'jalan'      => $jalan,
            'coordsJson' => $coordsJson,
        ]);
    }

    /**
     * Update jalan yang sudah ada.
     */
    public function update(Request $request, Jalan $jalan)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'alamat'      => 'nullable|string',
            'coordinates' => 'required|json',
            'foto_jalan'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coords = json_decode($request->coordinates, true);

        if (!is_array($coords) || count($coords) < 2) {
            return back()
                ->withErrors(['coordinates' => 'Minimal 2 titik diperlukan untuk membentuk jalan.'])
                ->withInput();
        }

        $panjang = $this->hitungPanjang($coords);

        if ($request->hasFile('foto_jalan')) {
            if ($jalan->foto_jalan) {
                Storage::disk('public')->delete($jalan->foto_jalan);
            }

            $fotoPath = $request->file('foto_jalan')->store('jalans', 'public');
        } else {
            $fotoPath = $jalan->foto_jalan;
        }

        $jalan->update([
            'name'        => $request->name,
            'alamat'      => $request->alamat,
            'coordinates' => json_encode($coords),
            'foto_jalan'  => $fotoPath,
            'panjang'     => $panjang,
        ]);

        if ($jalan->asset) {
            $jalan->asset->update([
                'nama' => $request->name,
            ]);
        }

        return redirect()
            ->route('admin.jalans.index')
            ->with('status', 'Data jalan berhasil diperbarui.');
    }

    public function destroy(Jalan $jalan)
    {
        if ($jalan->foto_jalan) {
            Storage::disk('public')->delete($jalan->foto_jalan);
        }

        if ($jalan->asset) {
            $jalan->asset->delete();
        }

        $jalan->delete();

        return back()->with('status', 'Data jalan berhasil dihapus.');
    }

    /**
     * Hitung panjang polyline (meter) dengan pendekatan bidang datar lokal.
     */
    private function hitungPanjang(array $coords): float
    {
        $points = [];
        foreach ($coords as $c) {
            if (!is_array($c)) {
                continue;
            }

            if (isset($c[0], $c[1])) {
                $points[] = [
                    'lat' => (float) $c[0],
                    'lng' => (float) $c[1],
                ];
            } elseif (isset($c['lat'], $c['lng'])) {
                $points[] = [
                    'lat' => (float) $c['lat'],
                    'lng' => (float) $c['lng'],
                ];
            }
        }

        if (count($points) < 2) {
            return 0.0;
        }

        $R = 6371000; // meter
        $refLat = deg2rad($points[0]['lat']);
        $refLng = deg2rad($points[0]['lng']);

        $xy = [];
        foreach ($points as $p) {
            $lat = deg2rad($p['lat']);
            $lng = deg2rad($p['lng']);

            $x = ($lng - $refLng) * $R * cos($refLat);
            $y = ($lat - $refLat) * $R;

            $xy[] = ['x' => $x, 'y' => $y];
        }

        $total = 0.0;
        for ($i = 0; $i < count($xy) - 1; $i++) {
            $dx = $xy[$i + 1]['x'] - $xy[$i]['x'];
            $dy = $xy[$i + 1]['y'] - $xy[$i]['y'];
            $total += sqrt($dx * $dx + $dy * $dy);
        }

        return round($total, 2);
    }
}
