@extends('layouts.dashboard')

@section('title', 'Kelola Berita Paroki')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Berita &amp; Warta Paroki</h1>
        <p class="module-subtitle">
            Kelola publikasi artikel berita, liputan pastoral, dan warta OMK Paroki Santo Paulus Wonosobo.
        </p>
    </div>
</div>

<!-- Toolbar Satu Baris (Responsif): Pill Kategori di Kiri, Search & + Tambah Berita di Kanan -->
<div class="filter-toolbar">
    <div class="pill-filter-group" role="navigation" aria-label="Filter Kategori Berita">
        <a href="{{ route('komsos.berita.index', array_filter(['q' => $searchQuery])) }}"
           class="pill-filter {{ empty($activeKategori) ? 'active' : '' }}">
            Semua
        </a>
        @foreach($kategoris as $kat)
            <a href="{{ route('komsos.berita.index', array_filter(['kategori' => $kat->slug, 'q' => $searchQuery])) }}"
               class="pill-filter {{ ($activeKategori === $kat->slug || (string) $activeKategori === (string) $kat->id) ? 'active' : '' }}">
                {{ $kat->nama_kategori }}
            </a>
        @endforeach
    </div>

    <div class="toolbar-right-actions">
        <form action="{{ route('komsos.berita.index') }}" method="GET" style="display: flex; align-items: center; gap: 0.5rem; flex: 1 1 auto;">
            @if(!empty($activeKategori))
                <input type="hidden" name="kategori" value="{{ $activeKategori }}">
            @endif
            <div class="search-input-wrap">
                <i class="fa-solid fa-magnifying-glass search-icon" aria-hidden="true"></i>
                <input type="search" name="q" value="{{ $searchQuery }}" class="form-control" placeholder="Cari judul berita..." aria-label="Cari judul berita">
            </div>
            <button type="submit" class="btn-paroki btn-secondary btn-sm">Cari</button>
            @if($searchQuery !== '' || !empty($activeKategori))
                <a href="{{ route('komsos.berita.index') }}" class="btn-paroki btn-secondary btn-sm" title="Reset Filter">Reset</a>
            @endif
        </form>

        <a href="{{ route('komsos.berita.create') }}" class="btn-paroki btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Berita
        </a>
    </div>
</div>

<!-- Tabel Berita -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Judul Berita</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beritas as $b)
                    <tr>
                        <td>
                            <strong style="color: var(--color-heading); display: block;">{{ $b->judul }}</strong>
                            <span style="font-size: 0.775rem; color: var(--color-text-secondary);">
                                {{ $b->author->name ?? 'Tim Komsos' }} &bull; {{ number_format($b->view_count) }} pembaca
                            </span>
                        </td>
                        <td>
                            <span class="badge-paroki badge-utama">{{ $b->kategori->nama_kategori ?? '-' }}</span>
                        </td>
                        <td style="white-space: nowrap;">
                            {{ $b->published_at ? $b->published_at->format('d/m/Y') : ($b->created_at ? $b->created_at->format('d/m/Y') : '-') }}
                        </td>
                        <td>
                            @if($b->status === 'published')
                                <span class="badge-paroki badge-published">Diterbitkan</span>
                            @else
                                <span class="badge-paroki badge-draft">Arsip</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div class="table-actions-cell">
                                <a href="{{ route('komsos.berita.edit', $b->id) }}" class="btn-paroki btn-secondary btn-xs" title="Edit Berita">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>

                                <form action="{{ route('komsos.berita.toggle_status', $b->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-paroki btn-secondary btn-xs" title="{{ $b->status === 'published' ? 'Arsipkan Berita' : 'Publikasikan Berita' }}">
                                        @if($b->status === 'published')
                                            <i class="fa-solid fa-box-archive"></i> Arsipkan
                                        @else
                                            <i class="fa-solid fa-earth-asia"></i> Publikasikan
                                        @endif
                                    </button>
                                </form>

                                <form action="{{ route('komsos.berita.destroy', $b->id) }}" method="POST" data-confirm="Hapus artikel berita '{{ $b->judul }}'?" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-paroki btn-ghost-danger btn-xs" title="Hapus Berita">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2.75rem; color: var(--color-text-secondary);">
                            @if($searchQuery !== '' || !empty($activeKategori))
                                Tidak ada berita yang sesuai dengan filter atau pencarian saat ini.
                            @else
                                Belum ada artikel berita yang ditulis. Klik tombol "+ Tambah Berita".
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $beritas->links('vendor.pagination.paroki') }}
</div>
@endsection
