@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')

<div class="max-w-3xl mx-auto py-4">
    <div class="bg-white rounded-2xl shadow p-6">

        <h1 class="text-2xl font-bold mb-2">
            Tambah Jadwal Presensi
        </h1>

        <p class="text-slate-500 mb-6">
            Lengkapi informasi jadwal kegiatan berikut.
        </p>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('schedules.store') }}"
              method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Nama Jadwal
                </label>
                <input type="text"
                       name="schedule_name"
                       value="{{ old('schedule_name') }}"
                       class="w-full border rounded-xl p-3"
                       placeholder="Contoh: Kuliah Pemrograman Web"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Jurusan / Departemen
                </label>
                <input type="text"
                       name="department"
                       value="{{ old('department') }}"
                       class="w-full border rounded-xl p-3"
                       placeholder="Contoh: Teknik Informatika"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Hari
                </label>
                <select name="day"
                        class="w-full border rounded-xl p-3"
                        required>
                    <option value="">Pilih Hari</option>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                        <option value="{{ $day }}"
                            {{ old('day') == $day ? 'selected' : '' }}>
                            {{ $day }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Jam Mulai
                </label>
                <input type="time"
                       name="start_time"
                       value="{{ old('start_time') }}"
                       class="w-full border rounded-xl p-3"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Jam Selesai
                </label>
                <input type="time"
                       name="end_time"
                       value="{{ old('end_time') }}"
                       class="w-full border rounded-xl p-3"
                       required>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Keterangan
                </label>
                <textarea name="description"
                          rows="3"
                          class="w-full border rounded-xl p-3"
                          placeholder="Tambahkan keterangan jika diperlukan">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">
                    Simpan Jadwal
                </button>

                <a href="{{ route('schedules.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection