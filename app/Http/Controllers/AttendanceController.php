<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Person;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('person')
            ->latest('attendance_date')
            ->get();

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $people = Person::orderBy('name')->get();

        return view('attendances.create', compact('people'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'person_id' => 'required|exists:people,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'note' => 'nullable|string',
        ]);

        $exists = Attendance::where('person_id', $validated['person_id'])
            ->where('attendance_date', $validated['attendance_date'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'person_id' => 'Data presensi untuk orang ini pada tanggal tersebut sudah ada.',
                ]);
        }

        Attendance::create($validated);

        return redirect()->route('attendances.index')
            ->with('success', 'Data presensi berhasil ditambahkan.');
    }
}