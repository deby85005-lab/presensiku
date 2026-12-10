@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container-fluid py-4">

    <h2 class="fw-bold">Dashboard Mahasiswa</h2>
    <p class="text-muted">
        Selamat datang, {{ $user->name }}!
    </p>

    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <h6 class="text-muted">Total Kehadiran</h6>
                <h2 class="fw-bold text-success">{{ $totalHadir }}</h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <h6 class="text-muted">Presensi Hari Ini</h6>
                <h2 class="fw-bold">{{ $totalPresensiHariIni }}</h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-body">
            <h5 class="fw-bold">Riwayat Presensi Saya</h5>

            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAttendances as $attendance)
                        <tr>
                            <td>{{ $attendance->attendance_date }}</td>
                            <td>{{ $attendance->status }}</td>
                            <td>{{ $attendance->note ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada riwayat presensi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection