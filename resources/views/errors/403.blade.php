<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 16px; }
        .container { text-align: center; max-width: 420px; }
        .code { font-size: 8rem; font-weight: 800; color: #e2e8f0; line-height: 1; }
        .icon-wrap { width: 80px; height: 80px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 24px auto; }
        h1 { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        p { color: #64748b; font-size: 0.9375rem; line-height: 1.6; }
        .btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 28px; padding: 10px 24px; background: #2563eb; color: white; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.2s; }
        .btn:hover { background: #1d4ed8; transform: translateY(-1px); }
    </style>
</head>
<body>
    <div class="container">
        <div class="code">403</div>
        <div class="icon-wrap">
            <svg width="36" height="36" fill="none" stroke="#ef4444" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1>Akses Ditolak</h1>
        <p>{{ $message ?? 'Anda tidak memiliki izin untuk mengakses halaman ini. Hubungi administrator jika Anda merasa ini adalah kesalahan.' }}</p>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('login') }}" class="btn">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>
</body>
</html>
