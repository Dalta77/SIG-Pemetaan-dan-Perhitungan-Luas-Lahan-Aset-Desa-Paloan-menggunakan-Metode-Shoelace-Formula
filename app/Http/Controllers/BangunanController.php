<?php

namespace App\Http\Controllers;

use App\Models\Bangunan;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BangunanController extends Controller
{
    public function index()
    {
        // Data untuk tabel (paginate)
        $items = Bangunan::latest()->paginate(10);

        // Data untuk marker peta
        $markers = [];
        foreach ($items as $b) {
            $markers[] = [
                'id'     => $b->id,
                'name'   => $b->name,
                'alamat' => $b->alamat_bangunan,
                'lat'    => (float) $b->latitude,
                'lng'    => (float) $b->longitude,
                'foto'   => $b->foto_aset
                    ? asset('storage/' . ltrim($b->foto_aset, '/'))
                    : null,
            ];
        }

        return view('admin.bangunans.index', [
            'items'   => $items,
            'markers' => $markers,
        ]);
    }

    public function create()
    {
        return view('admin.bangunans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'alamat_bangunan'  => 'nullable|string',
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'foto_aset'        => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $fotoPath = $request->hasFile('foto_aset')
            ? $request->file('foto_aset')->store('bangunans', 'public')
            : null;

        // buat asset
        $asset = Asset::create([
            'nama'       => $request->name,
            'kategori'   => 'bangunan',
            'status'     => 'draft',
            'created_by' => Auth::id(),
        ]);

        // buat bangunan
        Bangunan::create([
            'asset_id'        => $asset->id,
            'name'            => $request->name,
            'alamat_bangunan' => $request->alamat_bangunan,
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'foto_aset'       => $fotoPath,
        ]);

        return redirect()
            ->route('admin.bangunans.index')
            ->with('status', 'Bangunan berhasil disimpan.');
    }

    public function edit(Bangunan $bangunan)
    {
        return view('admin.bangunans.edit', compact('bangunan'));
    }

    public function update(Request $request, Bangunan $bangunan)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'alamat_bangunan'  => 'nullable|string',
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'foto_aset'        => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $fotoPath = $bangunan->foto_aset;
        if ($request->hasFile('foto_aset')) {
            $fotoPath = $request->file('foto_aset')->store('bangunans', 'public');
        }

        $bangunan->update([
            'name'            => $request->name,
            'alamat_bangunan' => $request->alamat_bangunan,
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'foto_aset'       => $fotoPath,
        ]);

        if ($bangunan->asset) {
            $bangunan->asset->update([
                'nama' => $request->name,
            ]);
        }

        return redirect()
            ->route('admin.bangunans.index')
            ->with('status', 'Bangunan berhasil diperbarui.');
    }

    public function destroy(Bangunan $bangunan)
    {
        if ($bangunan->asset) {
            $bangunan->asset->delete(); // FK cascade akan menghapus bangunans
        } else {
            $bangunan->delete();
        }

        return back()->with('status', 'Bangunan berhasil dihapus.');
    }
}
