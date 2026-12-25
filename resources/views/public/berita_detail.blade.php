@extends('layouts.public')

@section('title', $berita->judul . ' - Paroki Santo Paulus Wonosobo')

@section('content')
<div class="public-page-header">
    <div class="container" style="max-width: 860px;">
        <a href="{{ route('public.berita') }}" class="public-back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog Berita
        </a>
        <div style="margin-bottom: 0.35rem;">
            <span class="public-header-badge">{{ $berita->kategori->nama_kategori ?? 'Warta Paroki' }}</span>
        </div>
        <h1 style="font-size: 2.15rem; margin-bottom: 0.85rem; line-height: 1.25;">{{ $berita->judul }}</h1>
        <div style="font-size: 0.875rem; color: #E5DCDE; display: flex; gap: 1.5rem; flex-wrap: wrap;">
            <span><i class="fa-solid fa-user" style="color: var(--color-accent);"></i> {{ $berita->author->name ?? 'Tim Komsos' }}</span>
            <span><i class="fa-regular fa-calendar" style="color: var(--color-accent);"></i> {{ $berita->published_at ? $berita->published_at->isoFormat('dddd, D MMMM Y') : '' }}</span>
            <span><i class="fa-regular fa-eye" style="color: var(--color-accent);"></i> {{ number_format($berita->view_count) }} kali dibaca</span>
        </div>
    </div>
</div>

<div class="container section-py" style="max-width: 860px;">
    @if($berita->ringkasan)
        <div class="card-surface" style="font-size: 1.075rem; font-weight: 500; line-height: 1.7; margin-bottom: 1.75rem; border-left: 4px solid var(--color-primary);">
            {{ $berita->ringkasan }}
        </div>
    @endif

    <article class="card-static" style="padding: 2.25rem; font-size: 1.025rem; line-height: 1.8; color: var(--color-text-primary); margin-bottom: 2.5rem;">
        {!! nl2br(e($berita->isi)) !!}
    </article>

    @if($beritaTerkait->count() > 0)
        <div>
            <h3 style="font-size: 1.3rem; margin-bottom: 1.15rem; color: var(--color-heading);">Berita Lainnya</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 1.25rem;">
                @foreach($beritaTerkait as $bt)
                    <div class="card-paroki" style="padding: 1.15rem;">
                        <span style="font-size: 0.75rem; color: var(--color-text-secondary); font-weight: 600;">
                            {{ $bt->published_at ? $bt->published_at->isoFormat('D MMM Y') : '' }}
                        </span>
                        <h4 style="font-size: 1rem; margin-top: 0.3rem; line-height: 1.35;">
                            <a href="{{ route('public.berita.detail', $bt->slug) }}">{{ $bt->judul }}</a>
                        </h4>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
