
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>@yield('title', 'Keamanan') - Klinik Tanjung</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #ffffff;
            font-family: 'Poppins', sans-serif;
            color: #1e416f;
        }

        .mobile-container {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            min-height: 100dvh;
            margin: auto;
            background: #ffffff;
            position: relative;
            padding-bottom: 105px;
            overflow-x: hidden;
        }

        .page-header {
            padding: 30px 21px 0;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            color: #000000;
            margin-bottom: 13px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 800;
            line-height: 1.35;
            color: #204575;
            letter-spacing: -0.6px;
        }

        .page-subtitle {
            font-size: 11px;
            font-weight: 300;
            line-height: 1.6;
            color: #999999;
            margin-top: 3px;
        }

        .page-content {
            padding: 20px 20px 30px;
        }

        .security-card {
            background: #f2f7fd;
            border-radius: 17px;
        }

        .form-input {
            width: 100%;
            height: 43px;
            border: none;
            outline: none;
            border-radius: 16px;
            background: #f2f7fd;
            padding: 0 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            color: #204575;
        }

        .form-input::placeholder {
            color: #a5a5a5;
        }

        .primary-button {
            width: 100%;
            min-height: 44px;
            border-radius: 15px;
            background: #2f80ed;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 700;
        }

        .secondary-button {
            width: 100%;
            min-height: 43px;
            border: 1px solid #2f80ed;
            border-radius: 15px;
            background: white;
            color: #2f80ed;
            font-size: 13px;
            font-weight: 700;
        }

        .bottom-navigation {
            position: fixed;
            z-index: 100;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 430px;
            height: 70px;
            background: #2f80ed;
            border-radius: 13px 13px 0 0;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
            padding: 5px 5px 3px;
        }

        .bottom-navigation a {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 2px;
            color: #ffffff;
            font-size: 9px;
            font-weight: 400;
            text-decoration: none;
        }

        .bottom-navigation svg {
            width: 27px;
            height: 27px;
            stroke: white;
            fill: none;
            stroke-width: 2.2;
        }

        input, select, button {
            outline: none;
        }

        button {
            cursor: pointer;
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="mobile-container">

    {{-- Tombol kembali --}}
    <header class="page-header">
        <a href="{{ route('security.index') }}"
           onclick="if (history.length > 1) { event.preventDefault(); history.back(); }"
           class="back-button"
           aria-label="Kembali">

            <svg width="35" height="35" viewBox="0 0 24 24"
                 fill="currentColor">
                <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
            </svg>
        </a>

        @hasSection('page-heading')
            @yield('page-heading')
        @endif
    </header>

    {{-- Notifikasi dan isi halaman --}}
    <main class="page-content">

        @if(session('success'))
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-3 text-xs text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    {{-- Bottom navigation sesuai Figma --}}
    <footer class="bottom-navigation">

        <a href="#">
            <svg viewBox="0 0 24 24">
                <path d="M3 10.5L12 3l9 7.5V21H3V10.5Z"
                      fill="white" stroke="white"/>
                <path d="M9 21v-7h6v7" stroke="#2f80ed"
                      stroke-width="2"/>
            </svg>
            <span>Home</span>
        </a>

        <a href="#">
            <svg viewBox="0 0 24 24">
                <path d="M12 22s8-7.2 8-13a8 8 0 1 0-16 0c0 5.8 8 13 8 13Z"
                      fill="white" stroke="white"/>
                <circle cx="12" cy="9" r="2.8"
                        fill="#2f80ed" stroke="#2f80ed"/>
            </svg>
            <span>Explore</span>
        </a>

        <a href="#">
            <svg viewBox="0 0 24 24">
                <rect x="2" y="4" width="20" height="18"
                      rx="3" fill="white" stroke="white"/>
                <path d="M7 2v5M17 2v5M2 9h20"
                      stroke="#2f80ed"/>
                <path d="M7 13h2M12 13h2M17 13h1M7 17h2M12 17h2"
                      stroke="#2f80ed" stroke-width="2"/>
            </svg>
            <span>Bookings</span>
        </a>

        <a href="#">
            <svg viewBox="0 0 24 24">
                <path d="M4 3h16v18H4z"
                      fill="white" stroke="white"/>
                <path d="M8 8h8M8 12h8M8 16h6"
                      stroke="#2f80ed"/>
            </svg>
            <span>Riwayat</span>
        </a>

        <a href="#">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="4"
                        fill="white" stroke="white"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2Z"
                      fill="white" stroke="white"/>
            </svg>
            <span>Profile</span>
        </a>

    </footer>

</div>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);

        if (!input) return;

        input.type = input.type === 'password'
            ? 'text'
            : 'password';
    }
</script>

@stack('scripts')

</body>
</html>