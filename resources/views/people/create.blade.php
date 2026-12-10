@extends('layouts.app')

@section('title', 'Tambah Data')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

            <div class="mb-4">
                <h3 class="fw-bold mb-2">Tambah Mahasiswa / Pegawai</h3>
                <p class="text-muted mb-0">
                    Masukkan data identitas dan email untuk membuat akun PresensiKu.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('people.store') }}" method="POST">
                @csrf

                <h5 class="fw-bold text-primary mb-3">Data Identitas</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">NIM / Nomor Identitas</label>
                    <input type="text" name="identity_number"
                        class="form-control"
                        value="{{ old('identity_number') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name"
                        class="form-control"
                        value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="category" class="form-select" required>
                        <option value="">Pilih kategori</option>
                        <option value="Mahasiswa" {{ old('category') == 'Mahasiswa' ? 'selected' : '' }}>
                            Mahasiswa
                        </option>
                        <option value="Pegawai" {{ old('category') == 'Pegawai' ? 'selected' : '' }}>
                            Pegawai
                        </option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Jurusan / Bagian</label>
                    <input type="text" name="department"
                        class="form-control"
                        value="{{ old('department') }}" required>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold text-primary mb-2">Akun Login</h5>
                <p class="text-muted small">
                    Masukkan email aktif milik mahasiswa atau pegawai.
                    Link aktivasi akan dikirim ke email tersebut untuk membuat password sendiri.
                </p>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Email Login</label>
                    <input type="email" name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com" required>
                </div>

                <div class="alert alert-info small">
                    <strong>Informasi:</strong>
                    Akun belum bisa digunakan untuk login sebelum pemilik email
                    menyelesaikan proses aktivasi dan membuat password.
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    Simpan Data
                </button>

                <a href="{{ route('people.index') }}" class="btn btn-light border px-4">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>
@endsection