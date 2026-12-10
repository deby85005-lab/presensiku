@extends('layouts.app')

@section('title', 'Ajukan Izin dan Sakit')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('leave-requests.index') }}"
       class="text-blue-600 hover:underline">← Kembali</a>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 mt-5">
        <h1 class="text-2xl font-bold text-slate-800">Form Pengajuan Izin / Sakit</h1>
        <p class="text-slate-500 mt-2 mb-7">Lengkapi formulir berikut untuk mengajukan izin atau sakit.</p>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('leave-requests.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block font-semibold mb-2">Nama Mahasiswa / Pegawai</label>
                <select name="person_id" required class="w-full border rounded-xl p-3">
                    <option value="">-- Pilih Nama --</option>
                    @foreach($people as $person)
                        <option value="{{ $person->id }}" @selected(old('person_id') == $person->id)>
                            {{ $person->name }} - {{ $person->category }}
                        </option>
                    @endforeach
                </select>
                @if($people->isEmpty())
                    <p class="text-red-600 text-sm mt-2">Belum ada data mahasiswa atau pegawai. Tambahkan data terlebih dahulu.</p>
                @endif
            </div>

            <div class="mb-5">
                <label class="block font-semibold mb-2">Tanggal Pengajuan</label>
                <input type="date" name="request_date" value="{{ old('request_date') }}"
                       required class="w-full border rounded-xl p-3">
            </div>

            <div class="mb-5">
                <label class="block font-semibold mb-2">Jenis Pengajuan</label>
                <select name="type" required class="w-full border rounded-xl p-3">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Izin" @selected(old('type') == 'Izin')>Izin</option>
                    <option value="Sakit" @selected(old('type') == 'Sakit')>Sakit</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Alasan</label>
                <textarea name="reason" rows="4" required
                          class="w-full border rounded-xl p-3"
                          placeholder="Tuliskan alasan pengajuan...">{{ old('reason') }}</textarea>
            </div>

            <button type="submit"
                    @disabled($people->isEmpty())
                    class="bg-blue-600 hover:bg-blue-700 disabled:bg-slate-400 text-white px-6 py-3 rounded-xl font-semibold">
                Simpan Pengajuan
            </button>
        </form>
    </div>
</div>
@endsection