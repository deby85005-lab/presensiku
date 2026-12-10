@extends('layouts.app')

@section('title', 'Data Presensi')

@section('content')

<style>
    .attendance-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 10px 8px 30px;
        color: #202b43;
    }

    .attendance-page * {
        box-sizing: border-box;
    }

    .attendance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .attendance-heading small {
        color: #2457d6;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 11px;
    }

    .attendance-heading h2 {
        font-size: 27px;
        font-weight: 750;
        margin: 7px 0;
        color: #17233e;
    }

    .attendance-heading p {
        color: #8993a7;
        font-size: 14px;
        margin: 0;
    }

    .btn-add-attendance {
        background: linear-gradient(135deg, #2457d6, #3979f6);
        color: white;
        padding: 12px 21px;
        border-radius: 11px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 5px 14px rgba(36,87,214,.18);
        transition: .2s;
        white-space: nowrap;
    }

    .btn-add-attendance:hover {
        background: #1948bd;
        color: white;
        transform: translateY(-2px);
    }

    .attendance-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 27px;
    }

    .attendance-stat {
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 16px;
        padding: 21px;
        min-width: 0;
        box-shadow: 0 5px 20px rgba(24, 43, 77, .045);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .stat-label {
        color: #8993a7;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .stat-number {
        font-size: 27px;
        font-weight: 750;
        color: #17233e;
        line-height: 1;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-blue { background: #eaf0ff; color: #2457d6; }
    .stat-green { background: #e7f8ef; color: #169b61; }
    .stat-yellow { background: #fff5df; color: #d49722; }
    .stat-red { background: #ffebeb; color: #df4d59; }

    .attendance-card {
        background: white;
        border: 1px solid #edf0f6;
        border-radius: 17px;
        box-shadow: 0 5px 24px rgba(24, 43, 77, .05);
        overflow: hidden;
    }

    .attendance-card-header {
        padding: 23px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        border-bottom: 1px solid #edf0f6;
    }

    .attendance-card-header h5 {
        color: #17233e;
        font-weight: 750;
        font-size: 17px;
        margin: 0 0 6px;
    }

    .attendance-card-header p {
        color: #929bad;
        font-size: 13px;
        margin: 0;
    }

    .attendance-search {
        width: 260px;
        max-width: 100%;
        position: relative;
    }

    .attendance-search input {
        width: 100%;
        padding: 11px 14px 11px 38px;
        border: 1px solid #e5eaf2;
        border-radius: 10px;
        outline: none;
        font-size: 13px;
        background: #f9faff;
    }

    .attendance-search input:focus {
        border-color: #3979f6;
        box-shadow: 0 0 0 3px rgba(57,121,246,.10);
    }

    .attendance-search span {
        position: absolute;
        left: 13px;
        top: 9px;
        color: #8c97aa;
    }

    .attendance-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .attendance-table {
        width: 100%;
        min-width: 720px;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .attendance-table thead th {
        background: #f5f7fc;
        color: #68748b;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 16px 19px;
        border-bottom: 1px solid #e9edf5;
        white-space: nowrap;
    }

    .attendance-table tbody td {
        padding: 17px 19px;
        border-bottom: 1px solid #f0f2f7;
        font-size: 13px;
        color: #56627a;
        vertical-align: middle;
    }

    .attendance-table tbody tr:last-child td {
        border-bottom: none;
    }

    .attendance-table tbody tr:hover {
        background: #f9fbff;
    }

    .person-name {
        color: #202d48;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .person-id {
        color: #9aa3b3;
        font-size: 11px;
    }

    .attendance-date {
        color: #46536c;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-hadir { background: #e7f8ef; color: #15945b; }
    .status-izin { background: #fff4df; color: #c58a18; }
    .status-sakit { background: #eaf0ff; color: #2457d6; }
    .status-alpa { background: #ffebeb; color: #d94350; }

    .attendance-note {
        max-width: 250px;
        line-height: 1.6;
        color: #7d879a;
    }

    .attendance-empty {
        text-align: center;
        padding: 55px 20px !important;
    }

    .attendance-empty .empty-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        border-radius: 18px;
        background: #edf2ff;
        color: #2457d6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .attendance-empty h6 {
        color: #26334e;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .attendance-empty p {
        color: #9aa3b3;
        font-size: 13px;
        margin: 0;
    }

    @media (max-width: 1050px) {
        .attendance-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .attendance-page {
            padding: 5px 0 20px;
        }

        .attendance-heading h2 {
            font-size: 23px;
        }

        .attendance-header {
            align-items: flex-start;
        }

        .btn-add-attendance {
            width: 100%;
            text-align: center;
        }

        .attendance-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .attendance-stat {
            padding: 15px 12px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            font-size: 17px;
        }

        .stat-number {
            font-size: 23px;
        }

        .stat-label {
            font-size: 11px;
        }

        .attendance-card-header {
            padding: 18px;
        }

        .attendance-search {
            width: 100%;
        }
    }
</style>

<div class="attendance-page">

    {{-- HEADER --}}
    <div class="attendance-header">
        <div class="attendance-heading">
            <small>PRESENSIKU / DATA PRESENSI</small>
            <h2>Data Presensi</h2>
            <p>Pantau dan kelola kehadiran mahasiswa serta pegawai.</p>
        </div>

        <a href="{{ route('attendances.create') }}" class="btn-add-attendance">
            + Tambah Presensi
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="attendance-stats">

        <div class="attendance-stat">
            <div>
                <div class="stat-label">Total Presensi</div>
                <div class="stat-number">{{ $attendances->count() }}</div>
            </div>
            <div class="stat-icon stat-blue">▤</div>
        </div>

        <div class="attendance-stat">
            <div>
                <div class="stat-label">Hadir</div>
                <div class="stat-number" style="color:#15945b">
                    {{ $attendances->where('status', 'Hadir')->count() }}
                </div>
            </div>
            <div class="stat-icon stat-green">✓</div>
        </div>

        <div class="attendance-stat">
            <div>
                <div class="stat-label">Izin dan Sakit</div>
                <div class="stat-number" style="color:#d49722">
                    {{ $attendances->whereIn('status', ['Izin', 'Sakit'])->count() }}
                </div>
            </div>
            <div class="stat-icon stat-yellow">!</div>
        </div>

        <div class="attendance-stat">
            <div>
                <div class="stat-label">Alpa</div>
                <div class="stat-number" style="color:#df4d59">
                    {{ $attendances->where('status', 'Alpa')->count() }}
                </div>
            </div>
            <div class="stat-icon stat-red">×</div>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="attendance-card">

        <div class="attendance-card-header">
            <div>
                <h5>Riwayat Kehadiran</h5>
                <p>Informasi data presensi yang telah tercatat.</p>
            </div>

            <div class="attendance-search">
                <span>⌕</span>
                <input type="text" id="searchAttendance"
                       placeholder="Cari nama, NIM, atau status...">
            </div>
        </div>

        <div class="attendance-table-wrap">
            <table class="attendance-table" id="attendanceTable">

                <thead>
                    <tr>
                        <th style="width:65px;">No.</th>
                        <th>Mahasiswa / Pegawai</th>
                        <th>Tanggal Presensi</th>
                        <th>Status Kehadiran</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="person-name">
                                    {{ $attendance->person->name ?? 'Data tidak ditemukan' }}
                                </div>
                                <div class="person-id">
                                    ID: {{ $attendance->person->identity_number ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="attendance-date">
                                    {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                @if($attendance->status == 'Hadir')
                                    <span class="status-pill status-hadir">● Hadir</span>
                                @elseif($attendance->status == 'Izin')
                                    <span class="status-pill status-izin">● Izin</span>
                                @elseif($attendance->status == 'Sakit')
                                    <span class="status-pill status-sakit">● Sakit</span>
                                @else
                                    <span class="status-pill status-alpa">● Alpa</span>
                                @endif
                            </td>

                            <td>
                                <div class="attendance-note">
                                    {{ $attendance->note ?: '-' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="attendance-empty">
                                <div class="empty-icon">▤</div>
                                <h6>Belum Ada Data Presensi</h6>
                                <p>Data presensi yang ditambahkan akan tampil di halaman ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

<script>
    const searchInput = document.getElementById('searchAttendance');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#attendanceTable tbody tr');

        rows.forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
</script>

@endsection