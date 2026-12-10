@extends('layouts.app')

@section('title', 'Detail Data')

@section('content')

<div class="max-w-3xl mx-auto py-4">

    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold">Detail Data</h2>
                <p class="text-slate-500 mt-1">
                    Informasi lengkap mahasiswa atau pegawai.
                </p>
            </div>

            <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-xl">
                {{ $person->category }}
            </span>
        </div>

        <div class="space-y-4">

            <div class="border-b pb-3">
                <p class="text-slate-500 text-sm">NIM / Nomor Identitas</p>
                <p class="font-semibold text-lg">
                    {{ $person->identity_number }}
                </p>
            </div>

            <div class="border-b pb-3">
                <p class="text-slate-500 text-sm">Nama Lengkap</p>
                <p class="font-semibold text-lg">
                    {{ $person->name }}
                </p>
            </div>

            <div class="border-b pb-3">
                <p class="text-slate-500 text-sm">Kategori</p>
                <p class="font-semibold">
                    {{ $person->category }}
                </p>
            </div>

            <div class="border-b pb-3">
                <p class="text-slate-500 text-sm">Jurusan / Bagian</p>
                <p class="font-semibold">
                    {{ $person->department }}
                </p>
            </div>

            <div class="border-b pb-3">
                <p class="text-slate-500 text-sm">Email</p>
                <p class="font-semibold">
                    {{ $person->email ?? '-' }}
                </p>
            </div>

            <div class="border-b pb-3">
                <p class="text-slate-500 text-sm">Tanggal Ditambahkan</p>
                <p class="font-semibold">
                    {{ $person->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

        </div>

        <div class="flex gap-3 mt-6">

            <a href="{{ route('people.edit', $person->id) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">
                Edit Data
            </a>

            <a href="{{ route('people.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">
                Kembali
            </a>

        </div>

    </div>

</div>

@endsection