@extends('layouts.public')

@section('title', 'Berita Paroki - Paroki Santo Paulus Wonosobo')

@section('content')
<!-- Header -->
<div class="public-page-header">
    <div class="container">
        <span class="public-header-badge">Media Komsos &amp; OMK</span>
        <h1>Berita &amp; Kabar Paroki</h1>
        <p>
            Liputan kegiatan pastoral, pewartaan iman, dan informasi terkini dari seluruh sudut Paroki Santo Paulus Wonosobo.
        </p>
    </div>
</div>

<div class="container section-py">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        @forelse($beritas as $b)
            <div class="card-paroki" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                        <span class="badge-paroki badge-utama">{{ $b->kategori->nama_kategori ?? 'Warta Paroki' }}</span>
                        <span style="font-size: 0.8rem; color: var(--color-text-secondary);">
                            <i class="fa-regular fa-calendar"></i> {{ $b->published_at ? $b->published_at->isoFormat('D MMM Y') : '' }}
                        </span>
                    </div>

                    <h3 style="font-size: 1.25rem; margin-bottom: 0.65rem; line-height: 1.35;">
                        <a href="{{ route('public.berita.detail', $b->slug) }}">{{ $b->judul }}</a>
                    </h3>

                    <p style="font-size: 0.9rem; color: var(--color-text-secondary); line-height: 1.6; margin-bottom: 1.25rem;">
                        {{ $b->ringkasan ?? Str::limit(strip_tags($b->isi), 140) }}
                    </p>
                </div>

                <div style="border-top: 1px solid var(--color-border); padding-top: 0.85rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.825rem; color: var(--color-text-secondary);">
                    <span><i class="fa-solid fa-pen-nib"></i> {{ $b->author->name ?? 'Tim Komsos' }}</span>
                    <a href="{{ route('public.berita.detail', $b->slug) }}" class="btn-paroki btn-secondary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        @empty
            <div class="card-surface" style="grid-column: 1/-1; padding: 3rem; text-align: center;">
                <p style="color: var(--color-text-secondary); margin: 0;">Belum ada berita yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $beritas->links('vendor.pagination.paroki') }}
    </div>
</div>
@endsection
