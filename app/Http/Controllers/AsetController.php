<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Area;
use App\Models\Bangunan;
use App\Models\Jalan;
use App\Models\Approval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AsetController extends Controller
{
    /**
     * Halaman daftar aset + peta interaktif.
     */
    public function index()
    {
        // --- Data untuk MAP ---
        $points    = [];
        $polygons  = [];
        $polylines = [];

        // ===== 1) BANGUNAN -> MARKER (points) =====
        $bangunans = Bangunan::with('asset')->get();

        foreach ($bangunans as $b) {
            // skip kalau belum punya asset_id (harusnya selalu ada)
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

        // ===== 2) AREA -> POLYGON (polygons) =====
        $areas = Area::with('asset')->get();

        foreach ($areas as $area) {
            if (!$area->asset_id) {
                continue;
            }

            // coordinates bisa dari cast array atau string JSON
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
                'asset'    => $area->nama,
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

            // Ambil raw coordinates (bisa string JSON atau array cast)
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
                'nama'     => $jalan->nama,
                'alamat'   => $jalan->alamat ?? '-',
                'coords'   => $coordsNorm,
                'panjang'  => $jalan->panjang ?? 0,
                'foto'     => $jalan->foto_jalan
                    ? Storage::url($jalan->foto_jalan)
                    : null,
                'asset'    => optional($jalan->asset)->nama, // kalau mau tampil nama asset di popup
            ];
        }

        // --- Data untuk TABEL aset (Blade pakai $items) ---
        $items = Asset::latest()->paginate(10);

        return view('admin.assets.index', [
            'items'     => $items,
            'points'    => $points,
            'polygons'  => $polygons,
            'polylines' => $polylines,
        ]);
    }

    public function create()
    {
        // Di sistemmu aset dibuat lewat Tanah/Area, Bangunan, atau Jalan
        return redirect()
            ->route('admin.assets.index')
            ->with('status', 'Tambah aset dilakukan dari menu Tanah, Bangunan, atau Jalan.');
    }

    public function destroy(Asset $asset)
    {
        // Hapus approval yang terkait (kalau ada)
        Approval::where('asset_id', $asset->id)->delete();

        // Hapus asset (Area/Bangunan/Jalan yang terhubung akan ikut terhapus karena FK cascade)
        $asset->delete();

        return redirect()
            ->route('admin.assets.index')
            ->with('status', 'Aset dan data detail berhasil dihapus.');
    }

    /**
     * Ajukan aset ke Kepala Desa untuk approval.
     */
    public function submitApproval(Request $request, Asset $asset)
    {
        // Hanya boleh mengajukan dari status draft
        if ($asset->status !== 'draft') {
            return redirect()
                ->route('admin.assets.index')
                ->with('status', 'Aset ini tidak dalam status draft sehingga tidak bisa diajukan.');
        }

        // Buat / update data approval
        Approval::updateOrCreate(
            [
                'asset_id' => $asset->id,
                'status'   => 'menunggu',
            ],
            [
                'submitted_by' => Auth::id(),
                'approved_by'  => null,
                'catatan'      => null,
            ]
        );

        // Update status aset menjadi menunggu
        $asset->status = 'menunggu';
        $asset->save();

        return redirect()
            ->route('admin.assets.index')
            ->with('status', 'Aset berhasil diajukan ke Kepala Desa untuk approval.');
    }
}
