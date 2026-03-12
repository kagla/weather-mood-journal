<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>오늘의 날씨 기분 일기장</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-100">
    <!-- 헤더 -->
    <header class="bg-white/70 backdrop-blur-sm shadow-sm sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-4">
            <a href="/" class="text-2xl font-bold bg-gradient-to-r from-sky-500 to-indigo-500 bg-clip-text text-transparent">
                오늘의 날씨 기분 일기장
            </a>
        </div>
    </header>

    <!-- 성공 메시지 -->
    @if (session('success'))
        <div class="max-w-5xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- 콘텐츠 -->
    <main class="max-w-5xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>
