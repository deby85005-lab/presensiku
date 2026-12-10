@extends('layouts.app')

@section('title', 'QR Code Jadwal')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body text-center p-4">

            <h3 class="fw-bold mb-2">QR Code Presensi</h3>

            <p class="text-muted">
                {{ $schedule->schedule_name }}
            </p>

            <div class="my-4">
                {!! $qrCode !!}
            </div>

            <p class="mb-1">
                <strong>Jurusan/Bagian:</strong>
                {{ $schedule->department }}
            </p>

            <p class="mb-1">
                <strong>Hari:</strong> {{ $schedule->day }}
            </p>

            <p class="mb-1">
                <strong>Jam:</strong>
                {{ $schedule->start_time }} - {{ $schedule->end_time }}
            </p>

            <p class="text-muted small mt-3">
                QR Code berlaku sampai:
                {{ $schedule->qr_expires_at->format('d-m-Y H:i') }}
            </p>

            <a href="{{ route('schedules.index') }}"
               class="btn btn-secondary mt-3">
                Kembali ke Jadwal
            </a>

        </div>
    </div>
</div>
@endsection