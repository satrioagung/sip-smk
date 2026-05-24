<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; }
        .auth-bg { background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 30%, #312e81 60%, #1e40af 100%); min-height: 100vh; }
        .glass-card { background: rgba(255,255,255,0.07); backdrop-filter: blur(24px); border: 1px solid rgba(255,255,255,0.12); }
        .input-field { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); color: #f1f5f9; transition: all 0.3s; }
        .input-field::placeholder { color: rgba(255,255,255,0.35); }
        .input-field:focus { background: rgba(255,255,255,0.12); border-color: #60a5fa; box-shadow: 0 0 0 3px rgba(96,165,250,0.2); outline: none; }
        .btn-primary { background: linear-gradient(135deg, #2563eb, #4f46e5); transition: all 0.3s; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 30px rgba(37,99,235,0.4); }
    </style>
</head>
<body class="auth-bg flex items-center justify-center p-4" x-data="{ isLoading: false }">

    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">Lupa Kata Sandi?</h1>
            <p class="text-blue-200/70 text-sm mt-1">Kami akan mengirimkan tautan reset ke email Anda</p>
        </div>

        <div class="glass-card rounded-3xl p-8 shadow-2xl">
            @if (session('status'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-start gap-3">
                    <svg class="w-5 h-5 text-emerald-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-emerald-300 text-sm font-medium">Email Berhasil Dikirim!</p>
                        <p class="text-emerald-400/70 text-xs mt-0.5">{{ session('status') }}</p>
                    </div>
                </div>
            @endif

            <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan tautan untuk mereset kata sandi Anda.
            </p>

            <form method="POST" action="{{ route('password.email') }}" @submit="isLoading = true">
                @csrf

                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="input-field w-full pl-12 pr-4 py-3.5 rounded-xl text-sm font-medium"
                            placeholder="email@lembagaanda.sch.id"
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full py-3.5 text-white font-semibold text-sm rounded-xl flex items-center justify-center gap-2" :disabled="isLoading">
                    <template x-if="!isLoading">
                        <span>Kirim Tautan Reset</span>
                    </template>
                    <template x-if="isLoading">
                        <span class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            Mengirim...
                        </span>
                    </template>
                </button>

                <div class="mt-5 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-blue-400 hover:text-blue-300 transition-colors flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke halaman login
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
