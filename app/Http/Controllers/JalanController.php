<?php

namespace App\Http\Controllers;

use App\Models\Jalan;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JalanController extends Controller
{
    public function index()
    {
        // Data untuk tabel (paginate)
        $items = Jalan::latest()->paginate(10);

        // Data untuk polyline peta
        $polylines = [];
        foreach ($items as $j) {

            // Ambil koordinat mentah dari DB (bisa string JSON atau array)
            $coordsRaw = $j->coordinates ?? [];

            if (is_string($coordsRaw)) {
                $decoded = json_decode($coordsRaw, true);
                $coords  = is_array($decoded) ? $decoded : [];
            } elseif (is_array($coordsRaw)) {
                $coords = $coordsRaw;
            } else {
                $coords = [];
            }

            // Normalisasi ke bentuk [lat, lng]
            $coordsNorm = [];
            foreach ($coords as $c) {
                if (isset($c['lat'], $c['lng'])) {
                    $coordsNorm[] = [(float) $c['lat'], (float) $c['lng']];
                } elseif (is_array($c) && isset($c[0], $c[1])) {
                    $coordsNorm[] = [(float) $c[0], (float) $c[1]];
                }
            }

            $polylines[] = [
                'id'      => $j->id,
                'name'    => $j->name,
                'alamat'  => $j->alamat,
                'coords'  => $coordsNorm,
                'panjang' => $j->panjang,
                'foto'    => $j->foto_jalan
                    ? Storage::url($j->foto_jalan)
                    : null,
            ];
        }

        return view('admin.jalans.index', [
            'items'     => $items,
            'polylines' => $polylines,
        ]);
    }

    public function create()
    {
        return view('admin.jalans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'alamat'      => 'nullable|string',
            'panjang'     => 'nullable|numeric',
            'coordinates' => 'nullable|json', // data dari Leaflet (hidden input)
            'foto_jalan'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $fotoPath = $request->hasFile('foto_jalan')
            ? $request->file('foto_jalan')->store('jalans', 'public')
            : null;

        // decode koordinat dari hidden input
        $coords = $request->coordinates
            ? json_decode($request->coordinates, true)
            : [];

        if (!is_array($coords)) {
            $coords = [];
        }

        // Hitung panjang otomatis kalau panjang dikosongkan
        $panjang = $request->panjang ?: $this->hitungPanjang($coords);

        // buat asset induk
        $asset = Asset::create([
            'nama'       => $request->name,
            'kategori'   => 'jalan',
            'status'     => 'draft',
            'created_by' => Auth::id(),
        ]);

        // buat jalan
        Jalan::create([
            'asset_id'    => $asset->id,
            'name'        => $request->name,
            'alamat'      => $request->alamat,
            'panjang'     => $panjang,
            'coordinates' => $coords,   // simpan sebagai array (kolom JSON)
            'foto_jalan'  => $fotoPath,
        ]);

        return redirect()
            ->route('admin.jalans.index')
            ->with('status', 'Jalan berhasil disimpan.');
    }

    public function edit(Jalan $jalan)
    {
        // Ambil koordinat dari DB (bisa string JSON atau array)
        $coords = $jalan->coordinates;

        if (is_string($coords)) {
            $decoded = json_decode($coords, true);
            $coords  = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($coords)) {
            $coords = [];
        }

        // Normalisasi ke array [lat, lng] supaya gampang di-parse JS
        $normalized = [];
        foreach ($coords as $c) {
            if (is_array($c)) {
                if (isset($c['lat'], $c['lng'])) {
                    $normalized[] = [(float) $c['lat'], (float) $c['lng']];
                } elseif (isset($c[0], $c[1])) {
                    $normalized[] = [(float) $c[0], (float) $c[1]];
                }
            }
        }

        // Ini yang dikirim ke view → hidden input → di-JSON.parse di JS
        $coordsJson = json_encode($normalized ?: []);

        return view('admin.jalans.edit', compact('jalan', 'coordsJson'));
    }

    public function update(Request $request, Jalan $jalan)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'alamat'      => 'nullable|string',
            'panjang'     => 'nullable|numeric',
            'coordinates' => 'nullable|json',
            'foto_jalan'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $coords = $request->coordinates
            ? json_decode($request->coordinates, true)
            : [];

        if (!is_array($coords)) {
            $coords = [];
        }

        // kalau foto baru diupload, ganti path
        $fotoPath = $jalan->foto_jalan;
        if ($request->hasFile('foto_jalan')) {
            $fotoPath = $request->file('foto_jalan')->store('jalans', 'public');
        }

        // Hitung panjang otomatis kalau panjang dikosongkan
        $panjang = $request->panjang ?: $this->hitungPanjang($coords);

        $jalan->update([
            'name'        => $request->name,
            'alamat'      => $request->alamat,
            'panjang'     => $panjang,
            'coordinates' => $coords,   // tetap simpan sebagai array
            'foto_jalan'  => $fotoPath,
        ]);

        // sinkronkan nama di tabel asset
        if ($jalan->asset) {
            $jalan->asset->update([
                'nama' => $request->name,
            ]);
        }

        return redirect()
            ->route('admin.jalans.index')
            ->with('status', 'Jalan berhasil diperbarui.');
    }

    public function destroy(Jalan $jalan)
    {
        // hapus asset → FK bisa menghapus jalan juga
        if ($jalan->asset) {
            $jalan->asset->delete();
        } else {
            $jalan->delete();
        }

        return back()->with('status', 'Jalan berhasil dihapus.');
    }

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
