@extends('layouts.app')

@section('title', 'Izin dan Sakit')

@section('content')

<style>
    .leave-page {
        width: 100%;
        max-width: 1500px;
        margin: auto;
        padding: 10px 8px 30px;
        color: #202b43;
    }

    .leave-page * {
        box-sizing: border-box;
    }

    .leave-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 28px;
    }

    .leave-heading small {
        color: #2457d6;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: 1px;
    }

    .leave-heading h2 {
        color: #17233e;
        font-size: 27px;
        font-weight: 750;
        margin: 7px 0;
    }

    .leave-heading p {
        color: #8993a7;
        font-size: 14px;
        margin: 0;
    }

    .leave-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #2457d6, #3979f6);
        color: white;
        text-decoration: none;
        padding: 12px 21px;
        border-radius: 11px;
        font-weight: 650;
        box-shadow: 0 5px 14px rgba(36,87,214,.18);
        transition: .2s;
        white-space: nowrap;
    }

    .leave-add-btn:hover {
        color: white;
        background: #1948bd;
        transform: translateY(-2px);
    }

    .leave-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 27px;
    }

    .leave-stat-card {
        background: #fff;
        border: 1px solid #edf0f6;
        border-radius: 16px;
        padding: 21px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        box-shadow: 0 5px 20px rgba(24,43,77,.045);
    }

    .leave-stat-label {
        color: #8993a7;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .leave-stat-number {
        color: #17233e;
        font-size: 27px;
        font-weight: 750;
        line-height: 1;
    }

    .leave-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .leave-blue { background: #eaf0ff; color: #2457d6; }
    .leave-orange { background: #fff4df; color: #d49722; }
    .leave-green { background: #e7f8ef; color: #15945b; }
    .leave-red { background: #ffebeb; color: #df4d59; }

    .leave-table-card {
        background: white;
        border: 1px solid #edf0f6;
        border-radius: 17px;
        box-shadow: 0 5px 24px rgba(24,43,77,.05);
        overflow: hidden;
    }

    .leave-card-header {
        padding: 23px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        border-bottom: 1px solid #edf0f6;
    }

    .leave-card-header h5 {
        color: #17233e;
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .leave-card-header p {
        color: #929bad;
        font-size: 13px;
        margin: 0;
    }

    .leave-search {
        width: 270px;
        max-width: 100%;
        position: relative;
    }

    .leave-search input {
        width: 100%;
        padding: 11px 14px 11px 38px;
        border: 1px solid #e5eaf2;
        border-radius: 10px;
        outline: none;
        background: #f9faff;
        font-size: 13px;
    }

    .leave-search input:focus {
        border-color: #3979f6;
        box-shadow: 0 0 0 3px rgba(57,121,246,.10);
    }

    .leave-search span {
        position: absolute;
        left: 13px;
        top: 9px;
        color: #8c97aa;
    }

    .leave-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .leave-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .leave-table thead th {
        background: #f5f7fc;
        color: #68748b;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 16px 17px;
        border-bottom: 1px solid #e9edf5;
        white-space: nowrap;
    }

    .leave-table tbody td {
        padding: 17px;
        border-bottom: 1px solid #f0f2f7;
        font-size: 13px;
        color: #56627a;
        vertical-align: middle;
    }

    .leave-table tbody tr:last-child td {
        border-bottom: none;
    }

    .leave-table tbody tr:hover {
        background: #f9fbff;
    }

    .leave-person-name {
        color: #202d48;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .leave-person-id {
        color: #9aa3b3;
        font-size: 11px;
    }

    .leave-date {
        color: #46536c;
        font-weight: 600;
        white-space: nowrap;
    }

    .leave-type {
        display: inline-flex;
        align-items: center;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .type-izin {
        background: #eaf0ff;
        color: #2457d6;
    }

    .type-sakit {
        background: #fff0e8;
        color: #d47735;
    }

    .leave-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff4df;
        color: #c58a18;
    }

    .status-disetujui {
        background: #e7f8ef;
        color: #15945b;
    }

    .status-ditolak {
        background: #ffebeb;
        color: #d94350;
    }

    .leave-reason {
        max-width: 230px;
        line-height: 1.6;
        color: #7d879a;
    }

    .leave-action {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-wrap: wrap;
    }

    .leave-action form {
        display: inline-flex;
        margin: 0;
    }

    .leave-action a,
    .leave-action button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        text-decoration: none;
        border-radius: 7px;
        padding: 7px 10px;
        font-size: 11px;
        font-weight: 650;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .leave-detail {
        background: #eaf0ff;
        color: #2457d6;
    }

    .leave-detail:hover {
        background: #d8e4ff;
        color: #1948bd;
    }

    .leave-edit {
        background: #fff4df;
        color: #b98016;
    }

    .leave-edit:hover {
        background: #ffe9bd;
        color: #95650e;
    }

    .leave-delete {
        background: #ffebeb;
        color: #d94350;
    }

    .leave-delete:hover {
        background: #ffd7da;
        color: #b92735;
    }

    .leave-processed {
        font-size: 11px;
        color: #15945b;
        font-weight: 650;
        white-space: nowrap;
    }

    .leave-empty {
        text-align: center;
        padding: 55px 20px !important;
    }

    .leave-empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: #edf2ff;
        color: #2457d6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        margin: 0 auto 15px;
    }

    .leave-empty h6 {
        color: #26334e;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .leave-empty p {
        color: #9aa3b3;
        font-size: 13px;
        margin: 0;
    }

    @media (max-width: 1050px) {
        .leave-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .leave-page {
            padding: 5px 0 20px;
        }

        .leave-heading h2 {
            font-size: 23px;
        }

        .leave-add-btn {
            width: 100%;
        }

        .leave-stats {
            gap: 10px;
        }

        .leave-stat-card {
            padding: 15px 12px;
        }

        .leave-stat-icon {
            width: 38px;
            height: 38px;
            font-size: 17px;
        }

        .leave-stat-number {
            font-size: 23px;
        }

        .leave-stat-label {
            font-size: 11px;
        }

        .leave-card-header {
            padding: 18px;
        }

        .leave-search {
            width: 100%;
        }
    }
</style>

<div class="leave-page">

    {{-- HEADER --}}
    <div class="leave-header">
        <div class="leave-heading">
            <small>PRESENSIKU / IZIN DAN SAKIT</small>
            <h2>Data Izin dan Sakit</h2>
            <p>Kelola pengajuan izin dan sakit mahasiswa maupun pegawai.</p>
        </div>

        <a href="{{ route('leave-requests.create') }}" class="leave-add-btn">
            + Tambah Pengajuan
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

    {{-- RINGKASAN --}}
    <div class="leave-stats">

        <div class="leave-stat-card">
            <div>
                <div class="leave-stat-label">Total Pengajuan</div>
                <div class="leave-stat-number">{{ $leaveRequests->count() }}</div>
            </div>
            <div class="leave-stat-icon leave-blue">▤</div>
        </div>

        <div class="leave-stat-card">
            <div>
                <div class="leave-stat-label">Menunggu</div>
                <div class="leave-stat-number" style="color:#d49722">
                    {{ $leaveRequests->where('status', 'Menunggu')->count() }}
                </div>
            </div>
            <div class="leave-stat-icon leave-orange">◷</div>
        </div>

        <div class="leave-stat-card">
            <div>
                <div class="leave-stat-label">Disetujui</div>
                <div class="leave-stat-number" style="color:#15945b">
                    {{ $leaveRequests->where('status', 'Disetujui')->count() }}
                </div>
            </div>
            <div class="leave-stat-icon leave-green">✓</div>
        </div>

        <div class="leave-stat-card">
            <div>
                <div class="leave-stat-label">Ditolak</div>
                <div class="leave-stat-number" style="color:#df4d59">
                    {{ $leaveRequests->where('status', 'Ditolak')->count() }}
                </div>
            </div>
            <div class="leave-stat-icon leave-red">×</div>
        </div>

    </div>

    {{-- TABEL PENGAJUAN --}}
    <div class="leave-table-card">

        <div class="leave-card-header">
            <div>
                <h5>Daftar Pengajuan Izin dan Sakit</h5>
                <p>Informasi pengajuan dan status persetujuan.</p>
            </div>

            <div class="leave-search">
                <span>⌕</span>
                <input type="text" id="searchLeave"
                       placeholder="Cari nama, jenis, atau status...">
            </div>
        </div>

        <div class="leave-table-wrap">
            <table class="leave-table" id="leaveTable">
                <thead>
                    <tr>
                        <th style="width:65px;">No.</th>
                        <th>Mahasiswa / Pegawai</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Jenis Pengajuan</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="leave-person-name">
                                    {{ $leave->person->name ?? 'Data tidak ditemukan' }}
                                </div>
                                <div class="leave-person-id">
                                    ID: {{ $leave->person->identity_number ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="leave-date">
                                    {{ \Carbon\Carbon::parse($leave->request_date)->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                @if($leave->type == 'Izin')
                                    <span class="leave-type type-izin">Izin</span>
                                @else
                                    <span class="leave-type type-sakit">Sakit</span>
                                @endif
                            </td>

                            <td>
                                <div class="leave-reason">
                                    {{ $leave->reason }}
                                </div>
                            </td>

                            <td>
                                @if($leave->status == 'Menunggu')
                                    <span class="leave-status status-menunggu">● Menunggu</span>
                                @elseif($leave->status == 'Disetujui')
                                    <span class="leave-status status-disetujui">● Disetujui</span>
                                @else
                                    <span class="leave-status status-ditolak">● Ditolak</span>
                                @endif
                            </td>

                            {{-- KOLOM AKSI --}}
                            <td>
                                <div class="leave-action">

                                    @if($leave->status == 'Menunggu')

                                        {{-- SETUJUI --}}
                                        <form action="{{ route('leave-requests.update', $leave->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Setujui pengajuan ini?')">
                                            @csrf
                                            @method('PUT')

                                            <input type="hidden" name="status" value="Disetujui">

                                            <button type="submit" class="leave-detail">
                                                Setujui
                                            </button>
                                        </form>

                                        {{-- TOLAK --}}
                                        <form action="{{ route('leave-requests.update', $leave->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tolak pengajuan ini?')">
                                            @csrf
                                            @method('PUT')

                                            <input type="hidden" name="status" value="Ditolak">

                                            <button type="submit" class="leave-delete">
                                                Tolak
                                            </button>
                                        </form>

                                    @else
                                        <span class="leave-processed">
                                            Sudah diproses
                                        </span>
                                    @endif

                                    {{-- DETAIL --}}
                                    <a href="{{ route('leave-requests.show', $leave->id) }}"
                                       class="leave-detail">
                                        Detail
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('leave-requests.edit', $leave->id) }}"
                                       class="leave-edit">
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('leave-requests.destroy', $leave->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="leave-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="leave-empty">
                                <div class="leave-empty-icon">▤</div>
                                <h6>Belum Ada Pengajuan</h6>
                                <p>Data izin dan sakit yang ditambahkan akan tampil di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- FITUR PENCARIAN --}}
<script>
    const searchLeave = document.getElementById('searchLeave');

    if (searchLeave) {
        searchLeave.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#leaveTable tbody tr');

            rows.forEach(function (row) {
                row.style.display = row.innerText.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    }
</script>

@endsection