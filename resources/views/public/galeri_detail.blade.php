@extends('layouts.public')

@section('title', $album->judul . ' - Galeri Paroki Santo Paulus')

@section('content')
<div class="public-page-header">
    <div class="container">
        <a href="{{ route('public.galeri') }}" class="public-back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Album
        </a>
        <h1 style="font-size: 2.15rem; margin-bottom: 0.5rem;">{{ $album->judul }}</h1>
        <p style="font-size: 0.95rem;">
            Tanggal Kegiatan: <strong style="color: #FFFFFF;">{{ $album->tanggal_kegiatan ? $album->tanggal_kegiatan->isoFormat('D MMMM Y') : 'Dokumentasi Paroki' }}</strong>
            &bull; Total {{ $album->fotos->count() }} Foto
        </p>
    </div>
</div>

<div class="container section-py">
    @if($album->deskripsi)
        <div class="card-surface" style="margin-bottom: 2.25rem; font-size: 1rem; line-height: 1.7; max-width: 900px; margin-left: auto; margin-right: auto;">
            {{ $album->deskripsi }}
        </div>
    @endif

    @if($album->fotos->count() === 1)
        @php $singleFoto = $album->fotos->first(); @endphp
        <div style="max-width: 860px; margin: 0 auto;">
            <div class="card-paroki" style="padding: 1rem; text-align: center; overflow: hidden;">
                @if(Storage::disk('public')->exists($singleFoto->file_path))
                    <div class="js-lightbox-trigger" data-src="{{ asset('storage/' . $singleFoto->file_path) }}" data-caption="{{ $singleFoto->caption ?? $album->judul }}" role="button" tabindex="0" style="background-color: var(--color-surface-subtle); border-radius: var(--radius-md); overflow: hidden; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <img src="{{ asset('storage/' . $singleFoto->file_path) }}"
                             alt="{{ $singleFoto->caption ?? $album->judul }}"
                             style="width: 100%; max-width: 100%; height: auto; max-height: 75vh; object-fit: contain; display: block; margin: 0 auto; border-radius: var(--radius-md);">
                    </div>
                @else
                    <div style="height: 320px; background-color: var(--color-surface-subtle); display: flex; align-items: center; justify-content: center; border-radius: var(--radius-md);">
                        <div style="text-align: center; color: var(--color-text-secondary);">
                            <i class="fa-solid fa-image" style="font-size: 3rem; opacity: 0.4;"></i>
                            <div style="font-size: 0.85rem; margin-top: 0.5rem;">Foto Dokumentasi</div>
                        </div>
                    </div>
                @endif

                @if($singleFoto->caption)
                    <div style="margin-top: 1rem; padding: 0.5rem 1rem; background-color: var(--color-surface-subtle); border-radius: var(--radius-md); display: inline-block; border: 1px solid var(--color-border);">
                        <p style="font-size: 0.95rem; color: var(--color-text-primary); margin: 0; line-height: 1.5;">
                            {{ $singleFoto->caption }}
                        </p>
                    </div>
                @endif
                <div style="margin-top: 0.75rem; font-size: 0.8rem; color: var(--color-text-secondary);">
                    <i class="fa-solid fa-magnifying-glass-plus" style="margin-right: 0.25rem;"></i> Klik foto untuk memperbesar tampilan penuh
                </div>
            </div>
        </div>
    @elseif($album->fotos->count() > 1)
        <div class="galeri-grid-3">
            @foreach($album->fotos as $f)
                <div class="card-paroki" style="padding: 0.75rem; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="aspect-4-3 js-lightbox-trigger" data-src="{{ asset('storage/' . $f->file_path) }}" data-caption="{{ $f->caption ?? $album->judul }}" role="button" tabindex="0" style="border-radius: var(--radius-md); cursor: pointer;">
                            @if(Storage::disk('public')->exists($f->file_path))
                                <img src="{{ asset('storage/' . $f->file_path) }}" alt="{{ $f->caption ?? 'Foto Galeri' }}" class="galeri-img-cover">
                            @else
                                <div class="galeri-placeholder">
                                    <i class="fa-solid fa-image" style="font-size: 2.5rem; opacity: 0.4;"></i>
                                    <span style="font-size: 0.75rem; margin-top: 0.25rem;">Foto Dokumentasi</span>
                                </div>
                            @endif
                        </div>
                        @if($f->caption)
                            <p style="font-size: 0.875rem; color: var(--color-text-primary); margin-top: 0.75rem; line-height: 1.5;">
                                {{ $f->caption }}
                            </p>
                        @endif
                    </div>
                    <div style="margin-top: 0.75rem; text-align: right;">
                        <button type="button" class="btn-paroki btn-secondary btn-sm js-lightbox-trigger" data-src="{{ asset('storage/' . $f->file_path) }}" data-caption="{{ $f->caption ?? $album->judul }}">
                            <i class="fa-solid fa-expand"></i> Perbesar
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card-surface" style="padding: 3rem; text-align: center; max-width: 600px; margin: 0 auto;">
            <i class="fa-solid fa-images" style="font-size: 3rem; color: var(--color-text-secondary); opacity: 0.4; margin-bottom: 1rem;"></i>
            <p style="color: var(--color-text-secondary); margin: 0;">Foto-foto untuk album ini sedang diunggah oleh Tim Komsos.</p>
        </div>
    @endif
</div>

<!-- Lightbox Modal -->
<div id="galeriLightbox" class="lightbox-modal">
    <div id="galeriLightboxContent" class="lightbox-content">
        <button type="button" id="galeriLightboxClose" class="lightbox-close" aria-label="Tutup Foto">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img id="lightboxImage" src="" alt="Tampilan Penuh Foto" class="lightbox-img">
        <div id="lightboxCaption" class="lightbox-caption"></div>
    </div>
</div>
@endsection
