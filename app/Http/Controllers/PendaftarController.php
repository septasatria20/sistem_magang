<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class PendaftarController extends Controller
{
    public function create()
    {
        $lowongans = Lowongan::with('department')->get();
        return view('guest.daftar', compact('lowongans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_lowongan' => 'required|exists:lowongan,id',
            'name' => 'required',
            'gender' => 'required|in:L,P',
            'dob' => 'required|date',
            'address' => 'required',
            'no_telp' => 'required',
            'university' => 'required',
            'major' => 'required',
            'ipk' => 'required|numeric|min:0|max:4',
            'path_cv' => 'nullable|string'
        ]);

        Pendaftar::create($request->all());

        return redirect()->route('guest.dashboard')->with('success', 'Pendaftaran berhasil dikirim');
    }

    public function index()
    {
        $pendaftars = Pendaftar::with('lowongan.department')->get();
        return view('admin.pendaftar', compact('pendaftars'));
    }

    public function approve($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->update(['status' => 'A']);

        return redirect()->route('admin.pendaftar.index')->with('success', 'Pendaftar berhasil di-approve');
    }

    public function reject($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->update(['status' => 'R']);

        return redirect()->route('admin.pendaftar.index')->with('success', 'Pendaftar berhasil di-reject');
    }

    public function laporan()
    {
        $pendaftars = Pendaftar::with('lowongan.department')->get();
        $total = $pendaftars->count();
        $pending = $pendaftars->where('status', 'P')->count();
        $approved = $pendaftars->where('status', 'A')->count();
        $rejected = $pendaftars->where('status', 'R')->count();

        // Summary per departemen
        $departments = \App\Models\Department::with(['lowongans.pendaftars'])->get();
        $summary = $departments->map(function($dept) {
            $totalQuota = $dept->lowongans->sum('quota');
            $allPendaftars = $dept->lowongans->flatMap->pendaftars;
            $pendingCount = $allPendaftars->where('status', 'P')->count();
            $approvedCount = $allPendaftars->where('status', 'A')->count();
            $rejectedCount = $allPendaftars->where('status', 'R')->count();
            $sisaQuota = $totalQuota - $approvedCount;

            return [
                'department' => $dept->name,
                'total_quota' => $totalQuota,
                'pending' => $pendingCount,
                'approved' => $approvedCount,
                'rejected' => $rejectedCount,
                'sisa_quota' => $sisaQuota
            ];
        });

        return view('admin.laporan', compact('pendaftars', 'total', 'pending', 'approved', 'rejected', 'summary'));
    }
}
