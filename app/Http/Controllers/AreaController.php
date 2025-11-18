<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AreaController extends Controller
{
    /**
     * Tampilkan daftar area.
     */
    public function index()
    {
        $items = Area::with('asset')->latest()->paginate(10);

        // Format polygon untuk peta
        $polygons = $items->map(function ($area) {
            return [
                'id'     => $area->id,
                'nama'   => $area->nama,
                'alamat' => $area->alamat,
                'luas'   => $area->luas,
                'foto'   => $area->foto_aset ? asset('storage/' . $area->foto_aset) : null,
                'coords' => json_decode($area->coordinates, true),
            ];
        });

        return view('admin.areas.index', compact('items', 'polygons'));
    }

    /**
     * Form tambah area.
     */
    public function create()
    {
        return view('admin.areas.create');
    }

    /**
     * Simpan area baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'alamat'      => 'nullable|string',
            'coordinates' => 'required|json',
            'foto_aset'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coords = json_decode($request->coordinates, true);

        if (!is_array($coords) || count($coords) < 3) {
            return back()->withErrors(['coordinates' => 'Minimal 3 titik polygon diperlukan'])->withInput();
        }

        // Hitung luas
        $luas = $this->hitungLuas($coords);

        // Upload foto
        $fotoPath = $request->hasFile('foto_aset')
            ? $request->file('foto_aset')->store('areas', 'public')
            : null;

        /**
         * STEP 1: Buat Asset
         */
        $asset = Asset::create([
            'nama'       => $request->nama,
            'kategori'   => 'area',
            'created_by' => Auth::id(),
            'status'     => 'draft',
        ]);

        /**
         * STEP 2: Simpan data area dan aset_id
         */
        Area::create([
            'asset_id'   => $asset->id,
            'nama'       => $request->nama,
            'alamat'     => $request->alamat,
            'coordinates' => json_encode($coords),
            'foto_aset'  => $fotoPath,
            'luas'       => $luas,
        ]);

        return redirect()->route('admin.areas.index')->with('status', 'Area berhasil disimpan.');
    }

    /**
     * Edit area.
     */
    public function edit(Area $area)
    {
        return view('admin.areas.edit', compact('area'));
    }

    /**
     * Update area.
     */
    public function update(Request $request, Area $area)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'alamat'      => 'nullable|string',
            'coordinates' => 'required|json',
            'foto_aset'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coords = json_decode($request->coordinates, true);

        if (!is_array($coords) || count($coords) < 3) {
            return back()->withErrors(['coordinates' => 'Minimal 3 titik polygon diperlukan'])->withInput();
        }

        $luas = $this->hitungLuas($coords);

        // Upload foto jika baru
        $fotoPath = $request->hasFile('foto_aset')
            ? $request->file('foto_aset')->store('areas', 'public')
            : $area->foto_aset;

        // Update area
        $area->update([
            'nama'        => $request->nama,
            'alamat'      => $request->alamat,
            'coordinates' => json_encode($coords),
            'foto_aset'   => $fotoPath,
            'luas'        => $luas,
        ]);

        // Pastikan nama aset ikut berubah
        $area->asset->update([
            'nama' => $request->nama,
        ]);

        return redirect()->route('admin.areas.index')->with('status', 'Area berhasil diperbarui.');
    }

    /**
     * Hapus area + aset.
     */
    public function destroy(Area $area)
    {
        $area->delete();  // otomatis hapus asset karena FK cascade
        return back()->with('status', 'Area berhasil dihapus.');
    }

    /**
     * Hitung luas polygon (Shoelace Formula).
     */
    private function hitungLuas(array $coords): float
    {
        if (count($coords) < 3) {
            return 0;
        }

        // Normalisasi koordinat agar selalu dalam format ['lat'=>..., 'lng'=>...]
        $normalized = [];

        foreach ($coords as $c) {

            // Format 1: {"lat": x, "lng": y}
            if (isset($c['lat']) && isset($c['lng'])) {
                $normalized[] = ['lat' => (float)$c['lat'], 'lng' => (float)$c['lng']];
            }

            // Format 2: [lat, lng]
            elseif (is_array($c) && count($c) === 2) {
                $normalized[] = ['lat' => (float)$c[0], 'lng' => (float)$c[1]];
            }
        }

        // Jika gagal normalisasi
        if (count($normalized) < 3) {
            return 0;
        }

        // Shoelace
        $R = 6371000; // meter
        $refLat = deg2rad($normalized[0]['lat']);
        $refLng = deg2rad($normalized[0]['lng']);

        $xy = [];
        foreach ($normalized as $p) {
            $lat = deg2rad($p['lat']);
            $lng = deg2rad($p['lng']);
            $x = ($lng - $refLng) * $R * cos($refLat);
            $y = ($lat - $refLat) * $R;
            $xy[] = ['x' => $x, 'y' => $y];
        }

        $area = 0;
        $n = count($xy);
        for ($i = 0; $i < $n; $i++) {
            $j = ($i + 1) % $n;
            $area += $xy[$i]['x'] * $xy[$j]['y'] - $xy[$j]['x'] * $xy[$i]['y'];
        }

        return round(abs($area / 2), 2);
    }
}
