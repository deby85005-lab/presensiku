<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:Hadir,Izin,Sakit,Alpa',
        ]);

        // Periode laporan default: awal bulan sampai hari ini
        $startDate = $validated['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $validated['end_date'] ?? now()->toDateString();

        // Query dasar untuk menghitung ringkasan
        $summaryQuery = Attendance::whereBetween(
            'attendance_date',
            [$startDate, $endDate]
        );

        $totalHadir = (clone $summaryQuery)->where('status', 'Hadir')->count();
        $totalIzin = (clone $summaryQuery)->where('status', 'Izin')->count();
        $totalSakit = (clone $summaryQuery)->where('status', 'Sakit')->count();
        $totalAlpa = (clone $summaryQuery)->where('status', 'Alpa')->count();

        // Query daftar laporan
        $attendanceQuery = Attendance::with('person')
            ->whereBetween('attendance_date', [$startDate, $endDate]);

        if (!empty($validated['status'])) {
            $attendanceQuery->where('status', $validated['status']);
        }

        $attendances = $attendanceQuery
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('reports.index', compact(
            'attendances',
            'startDate',
            'endDate',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa'
        ));
    }
}
