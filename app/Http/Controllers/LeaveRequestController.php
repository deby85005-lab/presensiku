<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Person;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    // Menampilkan daftar pengajuan izin dan sakit
    public function index()
    {
        $leaveRequests = LeaveRequest::with('person')
            ->latest()
            ->get();

        return view('leave-requests.index', compact('leaveRequests'));
    }

    // Menampilkan form pengajuan
    public function create()
    {
        $people = Person::orderBy('name')->get();

        return view('leave-requests.create', compact('people'));
    }

    // Menyimpan pengajuan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'person_id' => 'required|exists:people,id',
            'request_date' => 'required|date',
            'type' => 'required|in:Izin,Sakit',
            'reason' => 'required|string|max:1000',
        ]);

        // Status awal otomatis Menunggu
        $validated['status'] = 'Menunggu';

        LeaveRequest::create($validated);

        return redirect()
            ->route('leave-requests.index')
            ->with('success', 'Pengajuan izin atau sakit berhasil disimpan.');
    }

    // Memperbarui status pengajuan oleh Admin
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Disetujui,Ditolak',
        ]);

        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->status = $validated['status'];
        $leaveRequest->save();

        return redirect()
            ->route('leave-requests.index')
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}