@extends('layouts.app')

@section('title', 'Dashboard | PresensiKu')

@section('content')

<div class="space-y-7">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-3xl p-7 md:p-9 shadow-xl"
         style="background: linear-gradient(115deg, #12366e 0%, #2563c9 55%, #60a5fa 100%);">

        <div class="absolute -right-10 -top-20 w-64 h-64 rounded-full bg-white opacity-10"></div>
        <div class="absolute right-40 -bottom-28 w-64 h-64 rounded-full bg-sky-200 opacity-20"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div>
                <p class="text-blue-100 text-sm font-semibold tracking-widest mb-3">
                    PRESENSIKU / DASHBOARD
                </p>

                <h1 class="text-3xl md:text-4xl font-extrabold text-white">
                    Selamat Datang! 👋
                </h1>

                <p class="text-blue-100 mt-3 max-w-xl text-sm md:text-base leading-relaxed">
                    Kelola dan pantau kehadiran mahasiswa maupun pegawai
                    dengan lebih mudah, cepat, dan terorganisir.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('attendances.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-blue-700 font-bold text-sm shadow-lg hover:bg-blue-50 transition">
                        + Catat Presensi
                    </a>

                    <a href="{{ route('reports.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-white/40 text-white font-semibold text-sm hover:bg-white/15 transition">
                        Lihat Rekap Presensi →
                    </a>
                </div>
            </div>

            <div class="bg-white/15 border border-white/25 backdrop-blur-md rounded-2xl p-5 min-w-48">
                <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider">
                    Tanggal Hari Ini
                </p>

                <p class="text-white text-2xl font-extrabold mt-2">
                    {{ now()->format('d M Y') }}
                </p>

                <p class="text-blue-100 text-sm mt-2">
                    {{ now()->translatedFormat('l') }}
                </p>

                <div class="mt-4 pt-3 border-t border-white/20">
                    <p class="text-xs text-blue-100">Status Sistem</p>
                    <p class="text-white text-sm font-semibold mt-1">
                        ● PresensiKu Aktif
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- JUDUL STATISTIK --}}
    <div class="flex items-center justify-between flex-wrap gap-2">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800">
                Ringkasan Kehadiran
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Statistik presensi pada hari ini
            </p>
        </div>

        <span class="px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
            DATA HARI INI
        </span>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        {{-- TOTAL ORANG --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-blue-100 hover:-translate-y-1 transition">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">
                    👥
                </div>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                    TOTAL
                </span>
            </div>

            <p class="text-slate-500 text-sm mt-5">Mahasiswa & Pegawai</p>
            <h3 class="text-4xl font-extrabold text-slate-800 mt-2">
                {{ $totalPeople }}
            </h3>
            <p class="text-xs text-slate-400 mt-3">Total data terdaftar</p>
        </div>

        {{-- HADIR --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-green-100 hover:-translate-y-1 transition">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center text-2xl">
                    ✓
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full">
                    HADIR
                </span>
            </div>

            <p class="text-slate-500 text-sm mt-5">Hadir Hari Ini</p>
            <h3 class="text-4xl font-extrabold text-green-600 mt-2">
                {{ $totalPresent }}
            </h3>
            <p class="text-xs text-slate-400 mt-3">Total presensi hadir</p>
        </div>

        {{-- IZIN DAN SAKIT --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-amber-100 hover:-translate-y-1 transition">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center text-2xl">
                    📝
                </div>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">
                    IZIN / SAKIT
                </span>
            </div>

            <p class="text-slate-500 text-sm mt-5">Izin dan Sakit Hari Ini</p>
            <h3 class="text-4xl font-extrabold text-amber-600 mt-2">
                {{ $totalIzin + $totalSakit }}
            </h3>
            <p class="text-xs text-slate-400 mt-3">
                Izin: {{ $totalIzin }} · Sakit: {{ $totalSakit }}
            </p>
        </div>

        {{-- ALPA --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-red-100 hover:-translate-y-1 transition">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-2xl bg-red-100 flex items-center justify-center text-2xl">
                    !
                </div>
                <span class="text-xs font-bold text-red-600 bg-red-50 px-3 py-1 rounded-full">
                    ALPA
                </span>
            </div>

            <p class="text-slate-500 text-sm mt-5">Tidak Hadir Tanpa Keterangan</p>
            <h3 class="text-4xl font-extrabold text-red-600 mt-2">
                {{ $totalAlpa }}
            </h3>
            <p class="text-xs text-slate-400 mt-3">Total alpa hari ini</p>
        </div>

    </div>

    {{-- GRAFIK DAN RINGKASAN --}}
    @php
        $totalToday = $totalPresent + $totalIzin + $totalSakit + $totalAlpa;

        $percentHadir = $totalToday > 0 ? ($totalPresent / $totalToday) * 100 : 0;
        $percentIzin = $totalToday > 0 ? ($totalIzin / $totalToday) * 100 : 0;
        $percentSakit = $totalToday > 0 ? ($totalSakit / $totalToday) * 100 : 0;
        $percentAlpa = $totalToday > 0 ? ($totalAlpa / $totalToday) * 100 : 0;
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- GRAFIK --}}
        <div class="xl:col-span-2 bg-white rounded-2xl p-6 md:p-7 shadow-lg border border-blue-100">

            <div class="flex justify-between items-center flex-wrap gap-3">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-800">
                        Statistik Kehadiran
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Aktivitas presensi selama 7 hari terakhir
                    </p>
                </div>

                <span class="text-xs font-bold text-blue-700 bg-blue-50 px-3 py-2 rounded-lg">
                    7 HARI TERAKHIR
                </span>
            </div>

            <div class="mt-8 flex items-end justify-between gap-3 h-52 border-b border-slate-200 pb-2">

                @foreach ($weeklyStats as $stat)

                    @php
                        $barHeight = $stat['total'] > 0
                            ? max(8, ($stat['total'] / $maxWeekly) * 100)
                            : 4;
                    @endphp

                    <div class="flex-1 h-full flex flex-col items-center justify-end">

                        <span class="text-xs font-bold text-slate-600 mb-2">
                            {{ $stat['total'] }}
                        </span>

                        <div class="w-full max-w-12 rounded-t-xl"
                             style="height: {{ $barHeight }}%; min-height: 4px; background: linear-gradient(180deg, #60a5fa, #2563eb);">
                        </div>

                        <span class="text-xs text-slate-500 mt-3 font-medium">
                            {{ $stat['label'] }}
                        </span>

                        <span class="text-xs text-slate-400 mt-1">
                            {{ $stat['date'] }}
                        </span>

                    </div>

                @endforeach

            </div>

            <div class="flex items-center gap-2 mt-5">
                <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                <span class="text-xs text-slate-500">
                    Jumlah seluruh catatan presensi per hari
                </span>
            </div>

        </div>

        {{-- RINGKASAN STATUS --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-blue-100">

            <h3 class="text-lg font-extrabold text-slate-800">
                Ringkasan Status
            </h3>
            <p class="text-sm text-slate-500 mt-1">
                Rincian kehadiran hari ini
            </p>

            <div class="space-y-5 mt-7">

                {{-- HADIR --}}
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="font-semibold text-slate-600">Hadir</span>
                        <span class="font-bold text-green-600">{{ $totalPresent }}</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full"
                             style="width: {{ $percentHadir }}%;"></div>
                    </div>
                </div>

                {{-- IZIN --}}
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="font-semibold text-slate-600">Izin</span>
                        <span class="font-bold text-amber-600">{{ $totalIzin }}</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-400 rounded-full"
                             style="width: {{ $percentIzin }}%;"></div>
                    </div>
                </div>

                {{-- SAKIT --}}
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="font-semibold text-slate-600">Sakit</span>
                        <span class="font-bold text-orange-600">{{ $totalSakit }}</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-400 rounded-full"
                             style="width: {{ $percentSakit }}%;"></div>
                    </div>
                </div>

                {{-- ALPA --}}
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="font-semibold text-slate-600">Alpa</span>
                        <span class="font-bold text-red-600">{{ $totalAlpa }}</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500 rounded-full"
                             style="width: {{ $percentAlpa }}%;"></div>
                    </div>
                </div>

            </div>

            <div class="mt-7 p-4 bg-blue-50 rounded-xl border border-blue-100">
                <p class="text-xs text-blue-600 font-semibold">
                    TOTAL CATATAN HARI INI
                </p>
                <p class="text-2xl font-extrabold text-blue-800 mt-1">
                    {{ $totalToday }}
                </p>
            </div>

        </div>

    </div>

    {{-- AKTIVITAS TERBARU --}}
    <div class="bg-white rounded-2xl shadow-lg border border-blue-100 overflow-hidden">

        <div class="p-6 flex justify-between items-center flex-wrap gap-3">
            <div>
                <h3 class="text-lg font-extrabold text-slate-800">
                    Aktivitas Presensi Terbaru
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Catatan presensi yang terakhir dimasukkan
                </p>
            </div>

            <a href="{{ route('attendances.index') }}"
               class="text-sm text-blue-600 font-bold hover:text-blue-800">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-blue-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-bold">Nama</th>
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold">Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($recentAttendances as $attendance)

                        <tr class="hover:bg-blue-50/60 transition">

                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">
                                    {{ $attendance->person->name ?? 'Data tidak tersedia' }}
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($attendance->status == 'Hadir')
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        Hadir
                                    </span>
                                @elseif ($attendance->status == 'Izin')
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                        Izin
                                    </span>
                                @elseif ($attendance->status == 'Sakit')
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-orange-100 text-orange-700">
                                        Sakit
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        Alpa
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $attendance->note ?: '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="text-4xl mb-3">📋</div>
                                <p class="font-bold text-slate-700">
                                    Belum ada aktivitas presensi
                                </p>
                                <p class="text-sm text-slate-400 mt-1">
                                    Data presensi akan muncul setelah dicatat.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

    {{-- AKSES CEPAT --}}
    <div>
        <h3 class="text-lg font-extrabold text-slate-800 mb-4">
            Akses Cepat
        </h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            <a href="{{ route('people.index') }}"
               class="bg-white p-5 rounded-2xl shadow-md border border-blue-100 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="text-2xl mb-3">👥</div>
                <p class="font-bold text-slate-800 text-sm">Data Anggota</p>
                <p class="text-xs text-slate-400 mt-1">Kelola data</p>
            </a>

            <a href="{{ route('attendances.index') }}"
               class="bg-white p-5 rounded-2xl shadow-md border border-blue-100 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="text-2xl mb-3">📋</div>
                <p class="font-bold text-slate-800 text-sm">Data Presensi</p>
                <p class="text-xs text-slate-400 mt-1">Kelola kehadiran</p>
            </a>

            <a href="{{ route('schedules.index') }}"
               class="bg-white p-5 rounded-2xl shadow-md border border-blue-100 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="text-2xl mb-3">📅</div>
                <p class="font-bold text-slate-800 text-sm">Jadwal</p>
                <p class="text-xs text-slate-400 mt-1">Atur jadwal</p>
            </a>

            <a href="{{ route('leave-requests.index') }}"
               class="bg-white p-5 rounded-2xl shadow-md border border-blue-100 hover:shadow-xl hover:-translate-y-1 transition">
                <div class="text-2xl mb-3">📝</div>
                <p class="font-bold text-slate-800 text-sm">Izin & Sakit</p>
                <p class="text-xs text-slate-400 mt-1">Kelola pengajuan</p>
            </a>

        </div>
    </div>

    {{-- FOOTER --}}
    <div class="text-center py-4">
        <p class="text-xs text-slate-500">
            © {{ date('Y') }} PresensiKu · Attendance Management System
        </p>
    </div>

</div>

@endsection