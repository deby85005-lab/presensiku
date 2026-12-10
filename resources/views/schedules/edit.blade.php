@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')

<div class="max-w-3xl mx-auto py-4">
    <div class="bg-white rounded-2xl shadow p-6">

        <h1 class="text-2xl font-bold mb-2">
            Edit Jadwal Presensi
        </h1>

        <p class="text-slate-500 mb-6">
            Perbarui informasi jadwal kegiatan.
        </p>

        <form action="{{ route('schedules.update', $schedule->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-2">Nama Jadwal</label>
                <input type="text"
                       name="schedule_name"
                       value="{{ old('schedule_name', $schedule->schedule_name) }}"
                       class="w-full border rounded-xl p-3"
                       required>
                @error('schedule_name')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Jurusan / Departemen</label>
                <input type="text"
                       name="department"
                       value="{{ old('department', $schedule->department) }}"
                       class="w-full border rounded-xl p-3"
                       required>
                @error('department')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Hari</label>
                <select name="day" class="w-full border rounded-xl p-3" required>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                        <option value="{{ $day }}"
                            {{ old('day', $schedule->day) == $day ? 'selected' : '' }}>
                            {{ $day }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Jam Mulai</label>
                <input type="time"
                       name="start_time"
                       value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}"
                       class="w-full border rounded-xl p-3"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Jam Selesai</label>
                <input type="time"
                       name="end_time"
                       value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}"
                       class="w-full border rounded-xl p-3"
                       required>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Keterangan</label>
                <textarea name="description"
                          rows="3"
                          class="w-full border rounded-xl p-3">{{ old('description', $schedule->description) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">
                    Simpan Perubahan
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