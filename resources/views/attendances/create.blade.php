@extends('layouts.app')

@section('title', 'Tambah Presensi')

@section('content')

<div class="max-w-3xl mx-auto py-4">
    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-2xl font-bold mb-2">
            Tambah Data Presensi
        </h2>

        <p class="text-slate-500 mb-6">
            Masukkan informasi kehadiran mahasiswa atau pegawai.
        </p>

        <form action="{{ route('attendances.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Nama Mahasiswa / Pegawai
                </label>

                <select name="person_id"
                        class="w-full border rounded-xl p-3"
                        required>
                    <option value="">Pilih Nama</option>

                    @foreach($people as $person)
                        <option value="{{ $person->id }}"
                            {{ old('person_id') == $person->id ? 'selected' : '' }}>
                            {{ $person->name }} - {{ $person->category }}
                        </option>
                    @endforeach
                </select>

                @error('person_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Tanggal Presensi
                </label>

                <input type="date"
                       name="attendance_date"
                       value="{{ old('attendance_date', date('Y-m-d')) }}"
                       class="w-full border rounded-xl p-3"
                       required>

                @error('attendance_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Status Kehadiran
                </label>

                <select name="status"
                        class="w-full border rounded-xl p-3"
                        required>
                    <option value="">Pilih Status</option>
                    <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                    <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="Alpa" {{ old('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                </select>

                @error('status')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Keterangan
                </label>

                <textarea name="note"
                          rows="3"
                          class="w-full border rounded-xl p-3"
                          placeholder="Masukkan keterangan jika ada">{{ old('note') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">
                    Simpan Presensi
                </button>

                <a href="{{ route('attendances.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection