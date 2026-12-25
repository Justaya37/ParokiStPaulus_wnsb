@extends('layouts.dashboard')

@section('title', 'Audit & Error Log Monitoring')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Audit &amp; Error Log Monitoring</h1>
        <p class="module-subtitle">
            Pusat audit trail komprehensif: aktivitas otentikasi &amp; mutasi data, pelaporan error otomatis server, dan database trigger MySQL.
        </p>
    </div>
    <div>
        @if(app()->environment(['local', 'testing']))
            <form action="{{ route('admin.audit_logs.simulate_error') }}" method="POST" data-confirm="Picu simulasi error server untuk pengujian pelaporan otomatis?">
                @csrf
                <button type="submit" class="btn-paroki btn-danger btn-sm" title="Uji coba penanganan dan pelaporan error server">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Simulasi Error (Demo UAS)</span>
                </button>
            </form>
        @endif
    </div>
</div>

<!-- Tab Navigation Header -->
<div class="audit-tabs-bar">
    <a href="{{ route('admin.audit_logs', ['tab' => 'activity']) }}" class="audit-tab-link {{ $tab === 'activity' ? 'active' : '' }}">
        <i class="fa-solid fa-user-clock"></i>
        <span>1. Log Aktivitas &amp; Login</span>
        <span class="badge-paroki badge-stasi" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">{{ $activityLogs->total() }}</span>
    </a>

    <a href="{{ route('admin.audit_logs', ['tab' => 'errors']) }}" class="audit-tab-link {{ $tab === 'errors' ? 'active' : '' }}">
        <i class="fa-solid fa-bug"></i>
        <span>2. Error Reporting Server</span>
        @if($unresolvedCount > 0)
            <span class="badge-paroki badge-danger" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">
                {{ $unresolvedCount }} Baru
            </span>
        @else
            <span class="badge-paroki badge-published" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">{{ $errorLogs->total() }}</span>
        @endif
    </a>

    <a href="{{ route('admin.audit_logs', ['tab' => 'triggers']) }}" class="audit-tab-link {{ $tab === 'triggers' ? 'active' : '' }}">
        <i class="fa-solid fa-database"></i>
        <span>3. Database Trigger Log</span>
        <span class="badge-paroki badge-utama" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">{{ $dbLogs->total() }}</span>
    </a>
</div>

{{-- TAB 1: LOG AKTIVITAS & LOGIN --}}
@if($tab === 'activity')
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.25rem; background-color: var(--color-surface-subtle); border-bottom: 1px solid var(--color-border); font-size: 0.85rem; color: var(--color-text-secondary);">
        <i class="fa-solid fa-circle-info" style="color: var(--color-accent); margin-right: 0.35rem;"></i>
        Merekam otomatis setiap aktivitas otentikasi (login berhasil, gagal login, logout) serta mutasi data (CREATE, UPDATE, DELETE) pada modul Berita, Renungan, Jadwal Misa, Agenda, Galeri, dan Pengguna.
    </div>
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 155px;">Waktu</th>
                    <th style="width: 120px;">Event</th>
                    <th style="width: 110px;">Modul</th>
                    <th style="width: 160px;">Pengguna</th>
                    <th>Deskripsi Aktivitas</th>
                    <th style="width: 140px;">IP / Perangkat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activityLogs as $act)
                    <tr>
                        <td style="font-size: 0.825rem; white-space: nowrap;">
                            {{ $act->created_at ? $act->created_at->format('d/m/Y H:i:s') : '-' }}
                        </td>
                        <td>
                            @php
                                $badgeClass = match($act->event) {
                                    'LOGIN', 'CREATE' => 'badge-published',
                                    'LOGIN_FAILED' => 'badge-draft',
                                    'LOGOUT' => 'badge-stasi',
                                    'UPDATE' => 'badge-utama',
                                    'DELETE' => 'badge-danger',
                                    default => 'badge-neutral'
                                };
                            @endphp
                            <span class="badge-paroki {{ $badgeClass }}" style="font-size: 0.725rem;">
                                {{ $act->event }}
                            </span>
                        </td>
                        <td><strong>{{ $act->module }}</strong></td>
                        <td>
                            <strong style="font-size: 0.85rem;">{{ $act->user_name ?? ($act->user?->name ?? 'Tamu') }}</strong>
                            <div style="font-size: 0.725rem; color: var(--color-text-secondary);">
                                Role: {{ $act->user_role ?? ($act->user?->role?->name ?? 'guest') }}
                            </div>
                        </td>
                        <td style="font-size: 0.875rem;">{{ $act->description }}</td>
                        <td style="font-size: 0.775rem;">
                            <code class="code-inline-paroki">{{ $act->ip_address ?? '-' }}</code>
                            @if($act->user_agent)
                                <details style="cursor: pointer; margin-top: 0.25rem;">
                                    <summary style="font-size: 0.72rem; color: var(--color-text-secondary);">Info Perangkat</summary>
                                    <div style="font-size: 0.675rem; color: var(--color-text-secondary); max-width: 180px; word-break: break-all; margin-top: 0.2rem;">
                                        {{ $act->user_agent }}
                                    </div>
                                </details>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada catatan aktivitas sistem yang terekam.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $activityLogs->appends(['tab' => 'activity'])->links('vendor.pagination.paroki') }}
</div>
@endif

{{-- TAB 2: ERROR REPORTING SERVER --}}
@if($tab === 'errors')
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.25rem; background-color: var(--color-surface-subtle); border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <div style="font-size: 0.85rem; color: var(--color-text-secondary);">
            <i class="fa-solid fa-server" style="color: var(--color-accent); margin-right: 0.35rem;"></i>
            Setiap exception otomatis dicatat ke tabel <code class="code-inline-paroki">error_logs</code>, berkas <code class="code-inline-paroki">storage/logs/laravel.log</code>, serta Webhook notifikasi developer.
        </div>
        <div>
            @if(config('services.error_report.webhook_url'))
                <span class="badge-paroki badge-published"><i class="fa-solid fa-link"></i> Webhook Aktif</span>
            @else
                <span class="badge-paroki badge-neutral"><i class="fa-solid fa-link-slash"></i> Webhook Opsional</span>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 155px;">Waktu</th>
                    <th style="width: 90px;">Level</th>
                    <th>Pesan Kesalahan &amp; Exception</th>
                    <th>Lokasi File &amp; Baris</th>
                    <th>Endpoint / URL</th>
                    <th style="width: 110px;">Status</th>
                    <th style="width: 130px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($errorLogs as $err)
                    <tr>
                        <td style="font-size: 0.825rem; white-space: nowrap;">
                            {{ $err->created_at ? $err->created_at->format('d/m/Y H:i:s') : '-' }}
                        </td>
                        <td>
                            <span class="badge-paroki {{ $err->level === 'CRITICAL' || $err->level === 'ERROR' ? 'badge-danger' : 'badge-draft' }}" style="font-size: 0.725rem;">
                                {{ $err->level }}
                            </span>
                        </td>
                        <td>
                            <strong style="color: var(--color-heading); font-size: 0.9rem; font-weight: 700;">{{ $err->message }}</strong>
                            <div style="font-size: 0.75rem; color: var(--color-text-secondary); margin-top: 0.25rem;">
                                <code class="code-inline-paroki">{{ $err->exception_class }}</code>
                            </div>
                            @if($err->stack_trace)
                                <details style="cursor: pointer; margin-top: 0.45rem;">
                                    <summary style="font-size: 0.75rem; color: var(--color-link); font-weight: 600;">Lihat Stack Trace Lengkap</summary>
                                    <pre class="pre-stack-trace">{{ $err->stack_trace }}</pre>
                                </details>
                            @endif
                        </td>
                        <td style="font-size: 0.8rem; word-break: break-all;">
                            {{ basename($err->file) }}:<strong>{{ $err->line }}</strong>
                            <div style="font-size: 0.7rem; color: var(--color-text-secondary);" title="{{ $err->file }}">
                                {{ Str::limit($err->file, 35) }}
                            </div>
                        </td>
                        <td style="font-size: 0.8rem;">
                            <span class="badge-paroki badge-stasi" style="font-size: 0.675rem; padding: 0.1rem 0.4rem;">{{ $err->method ?? 'GET' }}</span>
                            <div style="font-size: 0.75rem; color: var(--color-text-primary); margin-top: 0.2rem; word-break: break-all;">
                                {{ $err->url ?? '-' }}
                            </div>
                        </td>
                        <td>
                            @if($err->is_resolved)
                                <span class="badge-paroki badge-published"><i class="fa-solid fa-check"></i> Selesai</span>
                            @else
                                <span class="badge-paroki badge-danger"><i class="fa-solid fa-circle-exclamation"></i> Terbuka</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if(!$err->is_resolved)
                                <form action="{{ route('admin.audit_logs.resolve_error', $err->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-paroki btn-secondary btn-xs" title="Tandai issue error ini sudah diselesaikan">
                                        <i class="fa-solid fa-check-double"></i> Tandai Selesai
                                    </button>
                                </form>
                            @else
                                <span style="font-size: 0.75rem; color: var(--color-text-secondary);">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            <i class="fa-solid fa-shield-cat" style="font-size: 2rem; opacity: 0.3; margin-bottom: 0.5rem; display: block;"></i>
                            Tidak ada catatan error server. Sistem beroperasi dengan normal dan stabil.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $errorLogs->appends(['tab' => 'errors'])->links('vendor.pagination.paroki') }}
</div>
@endif

{{-- TAB 3: DATABASE TRIGGER LOG --}}
@if($tab === 'triggers')
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.25rem; background-color: var(--color-surface-subtle); border-bottom: 1px solid var(--color-border); font-size: 0.85rem; color: var(--color-text-secondary);">
        <i class="fa-solid fa-database" style="color: var(--color-accent); margin-right: 0.35rem;"></i>
        Dicatat otomatis langsung oleh <strong>MySQL Triggers (Engine-level)</strong> pada 4 tabel utama: <code class="code-inline-paroki">users</code>, <code class="code-inline-paroki">beritas</code>, <code class="code-inline-paroki">renungans</code>, dan <code class="code-inline-paroki">jadwal_ekaristis</code>.
    </div>
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 155px;">Waktu Perubahan</th>
                    <th style="width: 120px;">Tabel Target</th>
                    <th style="width: 80px;">ID Record</th>
                    <th style="width: 90px;">Aksi</th>
                    <th style="width: 150px;">Database User</th>
                    <th>Snapshot Perubahan Data (OLD &amp; NEW JSON)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dbLogs as $dbLog)
                    <tr>
                        <td style="font-size: 0.825rem; white-space: nowrap;">
                            {{ $dbLog->changed_at ? $dbLog->changed_at->format('d/m/Y H:i:s') : '-' }}
                        </td>
                        <td><code class="code-inline-paroki">{{ $dbLog->table_name }}</code></td>
                        <td><strong>#{{ $dbLog->record_id }}</strong></td>
                        <td>
                            @php
                                $actBadge = match($dbLog->action) {
                                    'INSERT' => 'badge-published',
                                    'UPDATE' => 'badge-utama',
                                    'DELETE' => 'badge-danger',
                                    default => 'badge-stasi'
                                };
                            @endphp
                            <span class="badge-paroki {{ $actBadge }}" style="font-size: 0.725rem;">
                                {{ $dbLog->action }}
                            </span>
                        </td>
                        <td style="font-size: 0.825rem; font-family: monospace;">{{ $dbLog->db_user }}</td>
                        <td>
                            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                                @if($dbLog->old_data)
                                    <details style="cursor: pointer; font-size: 0.75rem; flex: 1; min-width: 200px;">
                                        <summary style="color: var(--color-link); font-weight: 600;">Data Sebelum (OLD)</summary>
                                        <pre class="pre-json-diff">{{ json_encode($dbLog->old_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </details>
                                @endif

                                @if($dbLog->new_data)
                                    <details style="cursor: pointer; font-size: 0.75rem; flex: 1; min-width: 200px;" open>
                                        <summary style="color: var(--color-success); font-weight: 600;">Data Sesudah (NEW)</summary>
                                        <pre class="pre-json-diff">{{ json_encode($dbLog->new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </details>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada riwayat audit log MySQL Trigger yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $dbLogs->appends(['tab' => 'triggers'])->links('vendor.pagination.paroki') }}
</div>
@endif
@endsection
