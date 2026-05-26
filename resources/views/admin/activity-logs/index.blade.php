<x-app-layout>
    <x-slot name="title">Log Aktivitas</x-slot>

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Log Aktivitas</h1>
            <p class="text-slate-500 text-sm mt-0.5">Audit trail semua aksi dalam sistem</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 bg-slate-100 rounded-lg text-xs font-medium text-slate-600">
                Total: {{ number_format($logs->total()) }} entri
            </span>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('admin.log.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">

            {{-- Search --}}
            <div class="lg:col-span-2">
                <label class="form-label">Cari Deskripsi</label>
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari aktivitas..."
                        class="form-input pl-9"
                    >
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            {{-- Filter Aksi --}}
            <div>
                <label class="form-label">Jenis Aksi</label>
                <select name="action" class="form-select">
                    <option value="">Semua Aksi</option>
                    @foreach(['login','logout','tambah','ubah','hapus','bayar','generate','export','import','toggle'] as $aksi)
                        <option value="{{ $aksi }}" {{ request('action') === $aksi ? 'selected' : '' }}>
                            {{ ucfirst($aksi) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Pengguna --}}
            <div>
                <label class="form-label">Pengguna</label>
                <select name="user_id" class="form-select">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Tanggal --}}
            <div>
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-input" max="{{ date('Y-m-d') }}">
            </div>

            {{-- Tombol --}}
            <div class="flex gap-2 sm:col-span-2 lg:col-span-5 pt-1">
                <button type="submit" class="btn btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    Filter
                </button>
                @if(request()->hasAny(['search','action','user_id','tanggal']))
                    <a href="{{ route('admin.log.index') }}" class="btn btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- TABEL LOG --}}
    <div class="card overflow-hidden">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:140px">Waktu</th>
                        <th style="width:90px">Aksi</th>
                        <th style="width:90px">Modul</th>
                        <th>Deskripsi</th>
                        <th style="width:130px">Pengguna</th>
                        <th style="width:80px">IP</th>
                        <th style="width:60px" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $aksiConfig = [
                                'login'    => ['bg-emerald-100', 'text-emerald-700', 'Login'],
                                'logout'   => ['bg-slate-100',   'text-slate-600',   'Logout'],
                                'tambah'   => ['bg-blue-100',    'text-blue-700',    'Tambah'],
                                'ubah'     => ['bg-amber-100',   'text-amber-700',   'Ubah'],
                                'hapus'    => ['bg-red-100',     'text-red-700',     'Hapus'],
                                'bayar'    => ['bg-emerald-100', 'text-emerald-700', 'Bayar'],
                                'generate' => ['bg-violet-100',  'text-violet-700',  'Generate'],
                                'export'   => ['bg-indigo-100',  'text-indigo-700',  'Export'],
                                'import'   => ['bg-cyan-100',    'text-cyan-700',    'Import'],
                                'toggle'   => ['bg-orange-100',  'text-orange-700',  'Toggle'],
                            ][$log->action] ?? ['bg-slate-100', 'text-slate-600', ucfirst($log->action)];
                        @endphp
                        <tr class="group">
                            <td class="text-xs text-slate-500 whitespace-nowrap">
                                {{ $log->created_at?->format('d/m/Y H:i:s') }}
                            </td>
                            <td>
                                <span class="badge text-xs {{ $aksiConfig[0] }} {{ $aksiConfig[1] }}">
                                    {{ $aksiConfig[2] }}
                                </span>
                            </td>
                            <td>
                                <span class="text-xs font-medium text-slate-600 capitalize">{{ str_replace('_', ' ', $log->module) }}</span>
                            </td>
                            <td>
                                <p class="text-sm text-slate-800 max-w-md truncate" title="{{ $log->description }}">
                                    {{ $log->description }}
                                </p>
                                @if($log->subject_type && $log->subject_id)
                                    <p class="text-xs text-slate-400 mt-0.5">
                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                    </p>
                                @endif
                            </td>
                            <td>
                                @if($log->user)
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0">
                                            {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                        </div>
                                        <span class="text-xs font-medium text-slate-700 truncate max-w-[80px]">{{ $log->user->name }}</span>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Sistem</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-xs font-mono text-slate-400">{{ $log->ip_address }}</span>
                            </td>
                            <td class="text-center">
                                @if($log->is_success)
                                    <span title="Berhasil">
                                        <svg class="w-4 h-4 text-emerald-500 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    </span>
                                @else
                                    <span title="{{ $log->error_message }}">
                                        <svg class="w-4 h-4 text-red-500 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                    </span>
                                @endif
                            </td>
                        </tr>

                        {{-- Detail baris (old/new values) --}}
                        @if(($log->old_values || $log->new_values) && request('detail'))
                            <tr class="bg-slate-50">
                                <td colspan="7" class="px-4 py-3">
                                    <div class="grid grid-cols-2 gap-4 text-xs">
                                        @if($log->old_values)
                                            <div>
                                                <p class="font-semibold text-slate-500 mb-1">NILAI LAMA</p>
                                                <pre class="bg-red-50 border border-red-100 rounded-lg p-2 text-red-700 overflow-auto max-h-20">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </div>
                                        @endif
                                        @if($log->new_values)
                                            <div>
                                                <p class="font-semibold text-slate-500 mb-1">NILAI BARU</p>
                                                <pre class="bg-emerald-50 border border-emerald-100 rounded-lg p-2 text-emerald-700 overflow-auto max-h-20">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center">
                                <svg class="w-12 h-12 mx-auto text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-slate-400 font-medium">Tidak ada log yang cocok</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($logs->hasPages())
        <div class="mt-4">
            <x-pagination :paginator="$logs"/>
        </div>
    @endif
</x-app-layout>
