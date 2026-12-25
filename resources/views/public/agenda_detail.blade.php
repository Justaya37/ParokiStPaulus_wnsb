@extends('layouts.public')

@section('title', $agenda->nama_kegiatan . ' - Paroki Santo Paulus Wonosobo')

@section('content')
<div class="public-page-header">
    <div class="container" style="max-width: 860px;">
        <a href="{{ route('public.agenda') }}" class="public-back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Agenda
        </a>
        <div style="margin-bottom: 0.35rem;">
            <span class="public-header-badge">{{ $agenda->kategori_kegiatan }}</span>
        </div>
        <h1 style="font-size: 2.15rem; margin-bottom: 0.65rem;">{{ $agenda->nama_kegiatan }}</h1>
        <p style="font-size: 0.95rem;">
            Penyelenggara: <strong style="color: #FFFFFF;">{{ $agenda->penyelenggara }}</strong>
        </p>
    </div>
</div>

<div class="container section-py" style="max-width: 860px;">
    <!-- Informasi Waktu & Tempat Card -->
    <div class="card-surface" style="margin-bottom: 2rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); gap: 1rem;">
        <div>
            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--color-text-secondary); margin-bottom: 0.2rem;">Tanggal:</div>
            <div style="font-size: 1rem; font-weight: 600; color: var(--color-heading);">
                {{ $agenda->tanggal_mulai ? $agenda->tanggal_mulai->isoFormat('dddd, D MMMM Y') : '' }}
                @if($agenda->tanggal_selesai && $agenda->tanggal_selesai != $agenda->tanggal_mulai)
                    &ndash; {{ $agenda->tanggal_selesai->isoFormat('D MMMM Y') }}
                @endif
            </div>
        </div>
        <div>
            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--color-text-secondary); margin-bottom: 0.2rem;">Waktu:</div>
            <div style="font-size: 1rem; font-weight: 600; color: var(--color-heading);">
                {{ $agenda->waktu_mulai ? date('H:i', strtotime($agenda->waktu_mulai)) . ' WIB' : 'Menyesuaikan' }}
            </div>
        </div>
        <div>
            <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--color-text-secondary); margin-bottom: 0.2rem;">Lokasi:</div>
            <div style="font-size: 1rem; font-weight: 600; color: var(--color-heading);">
                {{ $agenda->lokasi }}
            </div>
        </div>
    </div>

    <!-- Deskripsi Lengkap -->
    <div class="card-static" style="padding: 2rem; line-height: 1.8; font-size: 1.025rem;">
        {!! nl2br(e($agenda->deskripsi)) !!}
    </div>

    @if($agenda->kontak_person)
        <div class="card-surface" style="margin-top: 1.5rem; font-size: 0.9rem;">
            <i class="fa-solid fa-phone" style="color: var(--color-accent); margin-right: 0.5rem;"></i> Kontak Informasi / Narahubung: <strong>{{ $agenda->kontak_person }}</strong>
        </div>
    @endif
</div>
@endsection
