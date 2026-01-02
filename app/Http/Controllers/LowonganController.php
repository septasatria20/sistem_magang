<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Department;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::with('department')->get();
        return view('lowongan.index', compact('lowongans'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('lowongan.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dept_id' => 'required|exists:department,id',
            'posisi' => 'required',
            'quota' => 'required|integer',
            'deskripsi' => 'nullable'
        ]);

        Lowongan::create([
            'dept_id' => $request->dept_id,
            'posisi' => $request->posisi,
            'quota' => $request->quota,
            'deskripsi' => $request->deskripsi,
            'user_create' => auth()->id()
        ]);

        return redirect()->route('admin.lowongan.index')->with('Sukses', 'Lowongan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $departments = Department::all();
        return view('lowongan.edit', compact('lowongan', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dept_id' => 'required|exists:department,id',
            'posisi' => 'required',
            'quota' => 'required|integer',
            'deskripsi' => 'nullable'
        ]);

        $lowongan = Lowongan::findOrFail($id);
        $lowongan->update([
            'dept_id' => $request->dept_id,
            'posisi' => $request->posisi,
            'quota' => $request->quota,
            'deskripsi' => $request->deskripsi,
            'user_update' => auth()->id()
        ]);

        return redirect()->route('admin.lowongan.index')->with('success', 'Lowongan berhasil diupdate');
    }

    public function destroy($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->delete();

        return redirect()->route('admin.lowongan.index')->with('success', 'Lowongan berhasil dihapus');
    }

    public function guestIndex()
    {
        $lowongans = Lowongan::with('department')->get();
        return view('guest.lowongan', compact('lowongans'));
    }
}
