<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ScheduleController extends Controller
{
    // Menampilkan semua jadwal
    public function index()
    {
        $schedules = Schedule::latest()->get();

        return view('schedules.index', compact('schedules'));
    }

    // Menampilkan form tambah jadwal
    public function create()
    {
        return view('schedules.create');
    }

    // Menyimpan jadwal baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'schedule_name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'day' => 'required|string|max:20',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'description' => 'nullable|string',
        ]);

        $validated['qr_token'] = Str::random(64);
        $validated['qr_expires_at'] = now()->addHours(12);

        Schedule::create($validated);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    // Menampilkan QR Code jadwal
    public function showQr(string $id)
    {
        $schedule = Schedule::findOrFail($id);

        // Membuat token baru jika belum tersedia atau kedaluwarsa
        if (
            empty($schedule->qr_token) ||
            !$schedule->qr_expires_at ||
            $schedule->qr_expires_at->isPast()
        ) {
            $schedule->qr_token = Str::random(64);
            $schedule->qr_expires_at = now()->addHours(12);
            $schedule->save();
        }

        // Membuat gambar QR Code
        $qrCode = QrCode::format('svg')
            ->size(280)
            ->margin(2)
            ->generate($schedule->qr_token);

        return view('schedules.qr', compact('schedule', 'qrCode'));
    }

    // Menampilkan form edit jadwal
    public function edit(string $id)
    {
        $schedule = Schedule::findOrFail($id);

        return view('schedules.edit', compact('schedule'));
    }

    // Memperbarui jadwal
    public function update(Request $request, string $id)
    {
        $schedule = Schedule::findOrFail($id);

        $validated = $request->validate([
            'schedule_name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'day' => 'required|string|max:20',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'description' => 'nullable|string',
        ]);

        $schedule->update($validated);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    // Menghapus jadwal
    public function destroy(string $id)
    {
        $schedule = Schedule::findOrFail($id);

        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}