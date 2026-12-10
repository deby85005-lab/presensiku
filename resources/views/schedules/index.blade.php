@extends('layouts.app')

@section('title', 'Data Jadwal')

@section('content')

<style>
    .schedule-page {
        padding: 28px;
        background: #f5f7fc;
        min-height: 100vh;
    }

    .schedule-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .schedule-title {
        color: #172554;
        font-size: 27px;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .schedule-subtitle {
        color: #718096;
        margin: 0;
        font-size: 14px;
    }

    .btn-add-schedule {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        border: none;
        padding: 11px 19px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 5px 14px rgba(37, 99, 235, .20);
        transition: .2s;
    }

    .btn-add-schedule:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(37, 99, 235, .28);
    }

    .schedule-summary {
        background: linear-gradient(120deg, #172554, #1d4ed8);
        color: white;
        border-radius: 16px;
        padding: 23px 25px;
        margin-bottom: 25px;
        box-shadow: 0 7px 20px rgba(30, 64, 175, .13);
    }

    .summary-label {
        color: #dbeafe;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .summary-number {
        font-size: 32px;
        font-weight: 750;
        margin: 0;
    }

    .schedule-card {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .045);
        overflow: hidden;
    }

    .schedule-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .schedule-card-header h5 {
        color: #172554;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .schedule-card-header p {
        color: #8491a5;
        font-size: 13px;
        margin: 0;
    }

    .schedule-table {
        margin-bottom: 0;
        min-width: 850px;
    }

    .schedule-table thead th {
        background: #f3f6fc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 16px 14px;
        border: none;
        white-space: nowrap;
    }

    .schedule-table tbody td {
        padding: 17px 14px;
        color: #475569;
        font-size: 13px;
        border-color: #edf0f5;
        vertical-align: middle;
    }

    .schedule-table tbody tr:hover {
        background: #f8faff;
    }

    .schedule-name {
        color: #172554;
        font-weight: 700;
    }

    .schedule-badge {
        display: inline-block;
        background: #eaf1ff;
        color: #2454bd;
        padding: 6px 11px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .time-badge {
        background: #ecfdf5;
        color: #047857;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .action-buttons .btn {
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        padding: 7px 10px;
    }

    .btn-qr {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .btn-edit {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-qr:hover {
        background: #0284c7;
        color: white;
    }

    .btn-edit:hover {
        background: #ea580c;
        color: white;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
    }

    .empty-schedule {
        padding: 45px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    @media (max-width: 768px) {
        .schedule-page {
            padding: 16px;
        }

        .schedule-title {
            font-size: 23px;
        }

        .btn-add-schedule {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="schedule-page">

    {{-- Header --}}
    <div class="schedule-header">
        <div>
            <h3 class="schedule-title">Data Jadwal</h3>
            <p class="schedule-subtitle">
                Kelola jadwal kegiatan presensi mahasiswa dan pegawai.
            </p>
        </div>

        <a href="{{ route('schedules.create') }}" class="btn-add-schedule">
            + Tambah Jadwal
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="schedule-summary">
        <div class="summary-label">Total Jadwal Kegiatan</div>
        <h2 class="summary-number">{{ $schedules->count() }}</h2>
        <small style="color:#dbeafe;">
            Jadwal yang sudah terdaftar di PresensiKu
        </small>
    </div>

    {{-- Tabel Jadwal --}}
    <div class="schedule-card">

        <div class="schedule-card-header">
            <h5>Daftar Jadwal Kegiatan</h5>
            <p>Informasi jadwal yang telah ditambahkan.</p>
        </div>

        <div class="table-responsive">
            <table class="table schedule-table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Jadwal</th>
                        <th>Jurusan / Bagian</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $schedule)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="schedule-name">
                                    {{ $schedule->schedule_name }}
                                </div>
                            </td>

                            <td>
                                <span class="schedule-badge">
                                    {{ $schedule->department }}
                                </span>
                            </td>

                            <td>{{ $schedule->day }}</td>

                            <td>
                                <span class="time-badge">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </span>
                            </td>

                            <td>
                                {{ $schedule->description ?: '-' }}
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('schedules.qr', $schedule->id) }}"
                                       class="btn btn-qr">
                                        QR
                                    </a>

                                    <a href="{{ route('schedules.edit', $schedule->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('schedules.destroy', $schedule->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-schedule">
                                Belum ada jadwal yang ditambahkan.
                                <br>
                                Silakan klik tombol Tambah Jadwal.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection