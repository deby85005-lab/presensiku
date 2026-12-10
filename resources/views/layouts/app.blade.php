<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PresensiKu')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            color: #172554;
            background:
                radial-gradient(circle at 10% 10%, rgba(255,255,255,.98), transparent 35%),
                radial-gradient(circle at 90% 15%, rgba(147,197,253,.65), transparent 35%),
                radial-gradient(circle at 75% 90%, rgba(191,219,254,.75), transparent 38%),
                linear-gradient(135deg, #eaf4ff 0%, #c9e2ff 38%, #f8fbff 72%, #b9d8ff 100%);
            background-attachment: fixed;
        }

        .glow-bg {
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .28;
            pointer-events: none;
            z-index: 0;
        }

        .glow-one {
            background: #60a5fa;
            top: -100px;
            right: 10%;
        }

        .glow-two {
            background: #ffffff;
            bottom: -100px;
            left: 20%;
        }

        .sidebar {
            background: linear-gradient(180deg, #102b58 0%, #071a38 100%);
            border-right: 1px solid rgba(255,255,255,.15);
            box-shadow: 8px 0 30px rgba(15, 46, 90, .15);
        }

        .brand {
            color: #ffffff;
        }

        .menu-link {
            display: block;
            padding: 13px 15px;
            border-radius: 12px;
            color: #dbeafe;
            font-size: 13px;
            font-weight: 500;
            transition: all .25s ease;
            border: 1px solid transparent;
        }

        .menu-link:hover {
            color: #ffffff;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            border-color: rgba(255,255,255,.2);
            transform: translateX(4px);
            box-shadow: 0 5px 18px rgba(37,99,235,.25);
        }

        .logout-button {
            display: block;
            width: 100%;
            padding: 13px 15px;
            border-radius: 12px;
            color: #fecaca;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            border: 1px solid rgba(248,113,113,.25);
            background: rgba(220,38,38,.12);
            transition: all .25s ease;
            cursor: pointer;
        }

        .logout-button:hover {
            color: white;
            background: #dc2626;
            transform: translateX(4px);
        }

        .main-content {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .main-content .bg-white,
        .main-content .bg-white\/95 {
            background: rgba(255,255,255,.94) !important;
            color: #172554;
            border: 1px solid rgba(255,255,255,.8);
            box-shadow: 0 10px 30px rgba(30,64,175,.09);
        }

        .main-content input,
        .main-content select,
        .main-content textarea {
            background-color: #ffffff;
            color: #172554;
        }

        .main-content table {
            color: #1e293b;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #eaf2ff;
        }

        ::-webkit-scrollbar-thumb {
            background: #60a5fa;
            border-radius: 20px;
        }

        @media (max-width: 767px) {
            .main-content {
                padding: 18px !important;
            }
        }
    </style>
</head>

<body>

    <div class="glow-bg glow-one"></div>
    <div class="glow-bg glow-two"></div>

    <div class="flex min-h-screen relative">

        <!-- SIDEBAR -->
        <aside class="sidebar w-64 text-white p-6 hidden md:flex md:flex-col relative z-10">

            <h1 class="text-2xl font-extrabold mb-2 brand">
                Presensi<span class="text-blue-300">Ku.</span>
            </h1>

            <p class="text-xs text-blue-200/70 mb-10 tracking-widest">
                ATTENDANCE MANAGEMENT
            </p>

            <p class="text-xs text-blue-200/60 font-bold mb-4 tracking-widest">
                MENU UTAMA
            </p>

            <nav class="space-y-3">

                <a href="{{ route('dashboard') }}" class="menu-link">
                    ◈ &nbsp; Dashboard
                </a>

                <a href="{{ route('people.index') }}" class="menu-link">
                    ◈ &nbsp; Data Mahasiswa/Pegawai
                </a>

                <a href="{{ route('attendances.index') }}" class="menu-link">
                    ◈ &nbsp; Data Presensi
                </a>

                <a href="{{ route('schedules.index') }}" class="menu-link">
                    ◈ &nbsp; Jadwal
                </a>

                <a href="{{ route('leave-requests.index') }}" class="menu-link">
                    ◈ &nbsp; Izin dan Sakit
                </a>

                <a href="{{ route('reports.index') }}" class="menu-link">
                    ◈ &nbsp; Rekap Presensi
                </a>

            </nav>

            <div class="mt-auto pt-8">

                <div class="p-4 mb-4 rounded-2xl border border-blue-300/20 bg-blue-400/10">
                    <p class="text-xs text-blue-100 font-semibold">
                        PRESENSIKU SYSTEM
                    </p>
                    <p class="text-xs text-blue-100/70 mt-2 leading-relaxed">
                        Kelola kehadiran dengan lebih mudah, cepat, dan terorganisir.
                    </p>
                </div>

                <!-- TOMBOL LOGOUT -->
<form action="{{ route('logout') }}" method="POST" class="w-full">
    @csrf

    <button type="submit" class="logout-button">
        ↪ &nbsp; Logout / Keluar
    </button>
</form>

                    <button type="submit" class="logout-button">
                        ↪ &nbsp; Logout / Keluar
                    </button>
                </form>

            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-content flex-1 p-6 md:p-10">

            @yield('content')

        </main>

    </div>

</body>
</html>