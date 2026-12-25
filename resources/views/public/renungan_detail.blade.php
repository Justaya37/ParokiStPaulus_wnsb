@extends('layouts.public')

@section('title', $renungan->judul . ' - Renungan Gembala Paroki Santo Paulus')

@section('content')
<div class="public-page-header">
    <div class="container" style="max-width: 820px;">
        <a href="{{ route('public.renungan') }}" class="public-back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Kumpulan Renungan
        </a>
        <div style="margin-bottom: 0.35rem;">
            <span class="public-header-badge">Sapaan Gembala</span>
        </div>
        <h1 style="font-size: 2.15rem; margin-bottom: 0.75rem; line-height: 1.25;">{{ $renungan->judul }}</h1>

        @if($renungan->ayat_bacaan)
            <div style="font-size: 1.05rem; color: var(--color-accent); font-weight: 600; margin-bottom: 0.75rem;">
                <i class="fa-solid fa-book-bible"></i> Bacaan: {{ $renungan->ayat_bacaan }}
            </div>
        @endif

        <div style="font-size: 0.875rem; color: #E5DCDE; display: flex; gap: 1.5rem; flex-wrap: wrap;">
            <span><i class="fa-solid fa-user-tie" style="color: var(--color-accent);"></i> {{ $renungan->author->name ?? 'Romo Paroki' }}</span>
            <span><i class="fa-regular fa-calendar" style="color: var(--color-accent);"></i> {{ $renungan->tanggal_renungan ? $renungan->tanggal_renungan->isoFormat('dddd, D MMMM Y') : '' }}</span>
            <span><i class="fa-regular fa-eye" style="color: var(--color-accent);"></i> {{ number_format($renungan->view_count) }} kali dibaca</span>
        </div>
    </div>
</div>

<div class="container section-py" style="max-width: 820px;">
    <article class="card-static" style="padding: 2.5rem; font-size: 1.05rem; line-height: 1.85; color: var(--color-text-primary); margin-bottom: 2.5rem;">
        {!! nl2br(e($renungan->isi)) !!}

        <div style="margin-top: 2.25rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border); font-style: italic; color: var(--color-text-secondary); font-size: 0.95rem;">
            Berkah Dalem.<br>
            <strong style="color: var(--color-heading);">{{ $renungan->author->name ?? 'Romo Paroki Santo Paulus Wonosobo' }}</strong>
        </div>
    </article>
</div>
@endsection
