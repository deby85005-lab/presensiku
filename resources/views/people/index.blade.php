@extends('layouts.app')

@section('title', 'Data Mahasiswa & Pegawai')

@section('content')

<style>
    .people-page {
        padding: 25px;
        color: #202938;
    }

    .people-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .people-title {
        font-size: 27px;
        font-weight: 750;
        color: #172033;
        margin-bottom: 6px;
    }

    .people-subtitle {
        color: #7b8495;
        margin: 0;
        font-size: 14px;
    }

    .people-btn {
        background: #1746b3;
        color: white;
        border: none;
        padding: 12px 19px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .people-btn:hover {
        background: #10368e;
        color: white;
        transform: translateY(-2px);
    }

    .people-summary {
        background: linear-gradient(120deg, #101a32, #1746b3);
        color: white;
        padding: 23px 25px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(23, 70, 179, .16);
    }

    .people-summary small {
        color: #d5e1ff;
        font-size: 14px;
    }

    .people-summary h2 {
        font-size: 32px;
        font-weight: 750;
        margin: 8px 0 0;
    }

    .people-card {
        background: white;
        border: 1px solid #e9edf5;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(20, 35, 70, .05);
        overflow: hidden;
    }

    .people-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .people-card-header h5 {
        font-weight: 700;
        color: #172033;
        margin: 0 0 5px;
    }

    .people-card-header p {
        color: #8992a2;
        font-size: 13px;
        margin: 0;
    }

    .people-table {
        margin: 0;
        min-width: 850px;
    }

    .people-table thead th {
        background: #f3f6fc;
        color: #35415a;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 16px 14px;
        border: none;
        white-space: nowrap;
    }

    .people-table tbody td {
        padding: 17px 14px;
        vertical-align: middle;
        color: #465168;
        font-size: 13px;
        border-color: #edf0f5;
    }

    .people-table tbody tr:hover {
        background: #f7f9ff;
    }

    .person-name {
        font-weight: 700;
        color: #172033;
    }

    .person-number {
        color: #1746b3;
        font-weight: 650;
    }

    .person-badge {
        display: inline-block;
        background: #e9f0ff;
        color: #1746b3;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        margin: 2px;
    }

    .btn-detail {
        background: #e9f0ff;
        color: #1746b3;
    }

    .btn-edit {
        background: #fff3d9;
        color: #a66b00;
    }

    .btn-delete {
        background: #ffe9e9;
        color: #c33434;
    }

    .action-btn:hover {
        opacity: .8;
    }

    .people-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #8992a2 !important;
    }

    @media (max-width: 768px) {
        .people-page {
            padding: 15px;
        }

        .people-title {
            font-size: 22px;
        }
    }
</style>

<div class="people-page">

    {{-- HEADER --}}
    <div class="people-header">
        <div>
            <h3 class="people-title">Data Mahasiswa & Pegawai</h3>
            <p class="people-subtitle">
                Kelola informasi mahasiswa dan pegawai pada sistem PresensiKu.
            </p>
        </div>

        <a href="{{ route('people.create') }}" class="people-btn">
            + Tambah Data
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- TOTAL DATA --}}
    <div class="people-summary">
        <small>TOTAL MAHASISWA & PEGAWAI</small>
        <h2>{{ $people->count() }}</h2>
        <small>Jumlah data yang terdaftar di PresensiKu</small>
    </div>

    {{-- TABEL DATA --}}
    <div class="people-card">

        <div class="people-card-header">
            <h5>Daftar Mahasiswa & Pegawai</h5>
            <p>Informasi lengkap data yang telah terdaftar.</p>
        </div>

        <div class="table-responsive">
            <table class="table people-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM / ID</th>
                        <th>Nama Lengkap</th>
                        <th>Kategori</th>
                        <th>Jurusan / Bagian</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($people as $person)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="person-number">
                                    {{ $person->identity_number }}
                                </span>
                            </td>

                            <td>
                                <span class="person-name">
                                    {{ $person->name }}
                                </span>
                            </td>

                            <td>
                                <span class="person-badge">
                                    {{ $person->category }}
                                </span>
                            </td>

                            <td>{{ $person->department }}</td>

                            <td>{{ $person->email ?: '-' }}</td>

                            <td>
                                <a href="{{ route('people.show', $person->id) }}"
                                   class="action-btn btn-detail">
                                    Detail
                                </a>

                                <a href="{{ route('people.edit', $person->id) }}"
                                   class="action-btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('people.destroy', $person->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="people-empty">
                                Belum ada data mahasiswa atau pegawai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection