<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Jalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class JalanController extends Controller
{
    /**
     * Tampilkan daftar jalan + data polyline untuk peta.
     */
    public function index()
    {
        $items = Jalan::latest()->paginate(10);

        $polylines = $items->map(function ($j) {
            $coordsRaw = $j->coordinates;

            if (is_string($coordsRaw)) {
                $decoded = json_decode($coordsRaw, true);
                $coords = is_array($decoded) ? $decoded : [];
            } elseif (is_array($coordsRaw)) {
                $coords = $coordsRaw;
            } else {
                $coords = [];
            }

            return [
                'id'      => $j->id,
                'name'    => $j->name,
                'alamat'  => $j->alamat,
                'panjang' => $j->panjang,
                'foto_jalan'    => $j->foto_jalan ? Storage::url($j->foto_jalan) : null,
                'coords'  => $coords,
            ];
        });

        return view('admin.jalans.index', compact('items', 'polylines'));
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

        Jalan::create([
            'asset_id'    => $asset->id,      // pastikan ada kolom asset_id di tabel jalans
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
        return view('admin.jalans.edit', compact('jalan'));
    }

    /**
     * Update data jalan.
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

        $fotoPath = $request->hasFile('foto_jalan')
            ? $request->file('foto_jalan')->store('jalans', 'public')
            : $jalan->foto_jalan;

        $jalan->update([
            'name'        => $request->name,
            'alamat'      => $request->alamat,
            'coordinates' => json_encode($coords),
            'foto_jalan'  => $fotoPath,
            'panjang'     => $panjang,
        ]);

        // Opsional: update nama asset juga
        if ($jalan->asset) {
            $jalan->asset->update([
                'nama' => $request->name,
            ]);
        }

        return redirect()
            ->route('admin.jalans.index')
            ->with('status', 'Data jalan berhasil diperbarui.');
    }

    /**
     * Hapus jalan.
     */
    public function destroy(Jalan $jalan)
    {
        if ($jalan->foto_jalan) {
            Storage::disk('public')->delete($jalan->foto_jalan);
        }

        // Opsional: hapus asset juga kalau pakai relasi 1-1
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
        // Normalisasi ke format ['lat' => ..., 'lng' => ...]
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
