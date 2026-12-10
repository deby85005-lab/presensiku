<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Dashboard Mahasiswa dan Pegawai
        if (in_array($user->role, ['Mahasiswa', 'Pegawai'])) {

            $personId = $user->person_id;

            $totalHadir = $personId
                ? Attendance::where('person_id', $personId)
                    ->where('status', 'Hadir')
                    ->count()
                : 0;

            $totalPresensiHariIni = $personId
                ? Attendance::where('person_id', $personId)
                    ->whereDate('attendance_date', today())
                    ->count()
                : 0;

            $recentAttendances = $personId
                ? Attendance::where('person_id', $personId)
                    ->orderByDesc('attendance_date')
                    ->take(10)
                    ->get()
                : collect();

            if ($user->role === 'Mahasiswa') {
                return view('dashboard.mahasiswa', compact(
                    'user',
                    'totalHadir',
                    'totalPresensiHariIni',
                    'recentAttendances'
                ));
            }

            return view('dashboard.pegawai', compact(
                'user',
                'totalHadir',
                'totalPresensiHariIni',
                'recentAttendances'
            ));
        }

        // Dashboard Admin (menggunakan dashboard lama)
        $totalPeople = Person::count();
        $today = today();

        $totalPresent = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'Hadir')->count();

        $totalIzin = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'Izin')->count();

        $totalSakit = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'Sakit')->count();

        $totalAlpa = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'Alpa')->count();

        $totalAbsent = $totalIzin + $totalSakit + $totalAlpa;

        $weeklyStats = collect(range(6, 0))->map(function ($daysAgo) {
            $date = today()->subDays($daysAgo);

            $total = Attendance::whereDate('attendance_date', $date)->count();

            $hadir = Attendance::whereDate('attendance_date', $date)
                ->where('status', 'Hadir')->count();

            return [
                'label' => $date->translatedFormat('D'),
                'date' => $date->format('d M'),
                'total' => $total,
                'hadir' => $hadir,
            ];
        });

        $maxWeekly = max(1, $weeklyStats->max('total'));

        $recentAttendances = Attendance::with('person')
            ->orderByDesc('attendance_date')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalPeople',
            'totalPresent',
            'totalAbsent',
            'totalIzin',
            'totalSakit',
            'totalAlpa',
            'weeklyStats',
            'maxWeekly',
            'recentAttendances'
        ));
    }
}