@extends('layouts.app')

@section('title', 'Rekap Presensi')

@section('content')

<style>
    .report-page {
        width: 100%;
        max-width: 1500px;
        margin: auto;
        padding: 10px 8px 30px;
        color: #202b43;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .report-heading small {
        color: #2457d6;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: 1px;
    }

    .report-heading h2 {
        color: #17233e;
        font-size: 27px;
        font-weight: 750;
        margin: 7px 0;
    }

    .report-heading p {
        color: #8993a7;
        font-size: 14px;
        margin: 0;
    }

    .report-print {
        border: none;
        background: #2457d6;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 650;
        cursor: pointer;
    }

    .report-print:hover {
        background: #1948bd;
    }

    .report-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .report-stat {
        background: white;
        border: 1px solid #edf0f6;
        border-radius: 15px;
        padding: 21px;
        box-shadow: 0 5px 20px rgba(24,43,77,.045);
    }

    .report-stat-label {
        color: #8993a7;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .report-stat-number {
        font-size: 29px;
        font-weight: 750;
        line-height: 1;
    }

    .report-stat-desc {
        font-size: 11px;
        color: #a0a8b7;
        margin-top: 9px;
    }

    .stat-hadir { color: #15945b; }
    .stat-izin { color: #2457d6; }
    .stat-sakit { color: #d47735; }
    .stat-alpa { color: #df4d59; }

    .report-filter,
    .report-table-card {
        background: white;
        border: 1px solid #edf0f6;
        border-radius: 16px;
        box-shadow: 0 5px 24px rgba(24,43,77,.05);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .report-card-header {
        padding: 21px 24px;
        border-bottom: 1px solid #edf0f6;
    }

    .report-card-header h5 {
        color: #17233e;
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .report-card-header p {
        color: #929bad;
        font-size: 12px;
        margin: 0;
    }

    .report-filter-body {
        padding: 22px 24px;
    }

    .report-filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
        gap: 15px;
        align-items: end;
    }

    .report-filter label {
        display: block;
        color: #59657c;
        font-size: 12px;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .report-filter input,
    .report-filter select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #e5eaf2;
        border-radius: 9px;
        background: #f9faff;
        color: #46536c;
        font-size: 13px;
        outline: none;
    }

    .report-filter input:focus,
    .report-filter select:focus {
        border-color: #3979f6;
    }

    .report-filter-btn {
        border: none;
        background: #2457d6;
        color: white;
        padding: 11px 19px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
    }

    .report-reset {
        display: inline-block;
        margin-left: 8px;
        color: #68748b;
        font-size: 12px;
        text-decoration: none;
    }

    .report-reset:hover {
        color: #2457d6;
    }

    .report-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .report-table thead th {
        background: #f5f7fc;
        color: #68748b;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 16px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e9edf5;
    }

    .report-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #f0f2f7;
        font-size: 13px;
        color: #56627a;
        vertical-align: middle;
    }

    .report-table tbody tr:hover {
        background: #f9fbff;
    }

    .report-name {
        color: #202d48;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .report-id {
        color: #9aa3b3;
        font-size: 11px;
    }

    .report-date {
        white-space: nowrap;
        font-weight: 600;
    }

    .report-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .badge-hadir {
        background: #e7f8ef;
        color: #15945b;
    }

    .badge-izin {
        background: #eaf0ff;
        color: #2457d6;
    }

    .badge-sakit {
        background: #fff0e8;
        color: #d47735;
    }

    .badge-alpa {
        background: #ffebeb;
        color: #d94350;
    }

    .report-note {
        max-width: 230px;
        color: #7d879a;
        line-height: 1.5;
    }

    .report-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #929bad !important;
    }

    .report-period {
        color: #68748b;
        font-size: 12px;
        padding: 15px 22px;
        background: #fafbfe;
        border-bottom: 1px solid #edf0f6;
    }

    @media (max-width: 1050px) {
        .report-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .report-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .report-heading h2 {
            font-size: 23px;
        }

        .report-print {
            width: 100%;
        }

        .report-stats {
            gap: 10px;
        }

        .report-stat {
            padding: 16px 13px;
        }

        .report-stat-number {
            font-size: 24px;
        }

        .report-stat-label {
            font-size: 11px;
        }

        .report-filter-grid {
            grid-template-columns: 1fr;
        }

        .report-filter-body {
            padding: 17px;
        }
    }

    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }

        body {
            background: white !important;
        }

        .sidebar,
        .report-print,
        .report-filter,
        nav,
        .navbar {
            display: none !important;
        }

        .report-page {
            max-width: 100%;
            padding: 0;
        }

        .report-table-card,
        .report-stat {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .report-table {
            min-width: 100%;
        }
    }
</style>

<div class="report-page">

    {{-- HEADER --}}
    <div class="report-header">
        <div class="report-heading">
            <small>PRESENSIKU / LAPORAN</small>
            <h2>Rekap Presensi</h2>
            <p>Ringkasan dan laporan kehadiran mahasiswa maupun pegawai.</p>
        </div>

        <button class="report-print" onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    {{-- RINGKASAN --}}
    <div class="report-stats">

        <div class="report-stat">
            <div class="report-stat-label">Total Hadir</div>
            <div class="report-stat-number stat-hadir">
                {{ $totalHadir }}
            </div>
            <div class="report-stat-desc">Jumlah kehadiran</div>
        </div>

        <div class="report-stat">
            <div class="report-stat-label">Total Izin</div>
            <div class="report-stat-number stat-izin">
                {{ $totalIzin }}
            </div>
            <div class="report-stat-desc">Jumlah izin</div>
        </div>

        <div class="report-stat">
            <div class="report-stat-label">Total Sakit</div>
            <div class="report-stat-number stat-sakit">
                {{ $totalSakit }}
            </div>
            <div class="report-stat-desc">Jumlah sakit</div>
        </div>

        <div class="report-stat">
            <div class="report-stat-label">Total Alpa</div>
            <div class="report-stat-number stat-alpa">
                {{ $totalAlpa }}
            </div>
            <div class="report-stat-desc">Jumlah tanpa keterangan</div>
        </div>

    </div>

    {{-- FILTER LAPORAN --}}
    <div class="report-filter">

        <div class="report-card-header">
            <h5>Filter Laporan Kehadiran</h5>
            <p>Pilih periode dan status untuk melihat data presensi.</p>
        </div>

        <div class="report-filter-body">

            <form action="{{ route('reports.index') }}" method="GET">
                <div class="report-filter-grid">

                    <div>
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ $startDate }}">
                    </div>

                    <div>
                        <label for="end_date">Tanggal Selesai</label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ $endDate }}">
                    </div>

                    <div>
                        <label for="status">Status Kehadiran</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="Izin" {{ request('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                            <option value="Sakit" {{ request('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="Alpa" {{ request('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="report-filter-btn">
                            Terapkan
                        </button>

                        <a href="{{ route('reports.index') }}" class="report-reset">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="report-table-card">

        <div class="report-card-header">
            <h5>Laporan Kehadiran</h5>
            <p>Daftar seluruh riwayat presensi sesuai filter yang dipilih.</p>
        </div>

        <div class="report-period">
            Periode:
            <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong>
            sampai
            <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong>
            <span style="margin-left:10px;">
                | Total data: <strong>{{ $attendances->count() }}</strong>
            </span>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Mahasiswa / Pegawai</th>
                        <th>Nomor Identitas</th>
                        <th>Tanggal Presensi</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($attendances as $attendance)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="report-name">
                                    {{ $attendance->person->name ?? 'Data tidak ditemukan' }}
                                </div>
                            </td>

                            <td>
                                {{ $attendance->person->identity_number ?? '-' }}
                            </td>

                            <td class="report-date">
                                {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') }}
                            </td>

                            <td>
                                @if($attendance->status == 'Hadir')
                                    <span class="report-badge badge-hadir">Hadir</span>
                                @elseif($attendance->status == 'Izin')
                                    <span class="report-badge badge-izin">Izin</span>
                                @elseif($attendance->status == 'Sakit')
                                    <span class="report-badge badge-sakit">Sakit</span>
                                @else
                                    <span class="report-badge badge-alpa">Alpa</span>
                                @endif
                            </td>

                            <td>
                                <div class="report-note">
                                    {{ $attendance->note ?? '-' }}
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="report-empty">
                                Belum ada data kehadiran pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection