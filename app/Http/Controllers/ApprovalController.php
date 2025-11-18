<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        // Load semua relasi yang dibutuhkan
        $menunggu = Approval::with(['asset', 'submittedBy'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $disetujui = Approval::with(['asset', 'approvedBy', 'submittedBy'])
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        $ditolak = Approval::with(['asset', 'approvedBy', 'submittedBy'])
            ->where('status', 'ditolak')
            ->latest()
            ->get();

        return view('kepala.approval.index', [
            'menunggu'      => $menunggu,
            'disetujui'     => $disetujui,
            'ditolak'       => $ditolak,
            'pendingCount'  => $menunggu->count(),
            'approvedCount' => $disetujui->count(),
            'rejectedCount' => $ditolak->count(),
        ]);
    }

   public function approve(Approval $approval, Request $request)
    {
        // update status APPROVAL
        $approval->update([
            'status'      => 'disetujui',          // ⬅️ PENTING: tetap 'disetujui'
            'approved_by' => Auth::id(),
            'catatan'     => $request->catatan,
        ]);

        // update status ASSET → aktif
        if ($approval->asset) {
            $approval->asset->update([
                'status' => 'aktif',               // ⬅️ ini yang dipakai WelcomeController
            ]);
        }

        return back()->with('status', 'Aset berhasil disetujui dan sekarang aktif di peta publik.');
    }

   public function reject(Approval $approval, Request $request)
    {

        $approval->update([
            'status'      => 'ditolak',
            'approved_by' => Auth::id(),
            'catatan'     => $request->catatan,
        ]);

        // update status ASSET → misalnya nonaktif
        if ($approval->asset) {
            $approval->asset->update([
                'status' => 'nonaktif',            // atau 'draft' kalau kamu mau
            ]);
        }

        return back()->with('status', 'Aset ditolak dan tidak ditampilkan di peta publik.');
    }

    public function show(Approval $approval)
    {
        $approval->load(['asset', 'submittedBy', 'approvedBy']);

        return response()->json([
            'success' => true,
            'data'    => $approval,
        ]);
    }

    private function respondSuccess(Request $request, array $data)
    {
        if ($request->wantsJson()) {
            return response()->json(array_merge([
                'success' => true,
                'type'    => 'success',
            ], $data));
        }

        return back()->with('status', $data['message']);
    }

    private function respondError(Request $request, string $message)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'type'    => 'error',
                'message' => $message,
            ], 422);
        }

        return back()->with('error', $message);
    }

    private function respondException(Request $request, \Throwable $e)
    {
        $message = 'Terjadi kesalahan: ' . $e->getMessage();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'type'    => 'error',
                'message' => $message,
            ], 500);
        }

        return back()->with('error', $message);
    }
}
