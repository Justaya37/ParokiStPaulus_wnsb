@extends('layouts.dashboard')

@section('title', 'Kerasulan Gembala: Renungan & Sapaan')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Renungan &amp; Sapaan Gembala</h1>
        <p class="module-subtitle">
            Tulis, sunting, dan terbitkan sapaan rohani dan refleksi Sabda untuk umat Paroki Santo Paulus Wonosobo.
        </p>
    </div>
    <a href="{{ route('romo.renungan.create') }}" class="btn-paroki btn-primary">
        <i class="fa-solid fa-pen-nib"></i> Tulis Renungan Baru
    </a>
</div>

<!-- Tabel Renungan -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Judul Renungan</th>
                    <th>Ayat Bacaan</th>
                    <th>Tanggal Renungan</th>
                    <th>Status</th>
                    <th>Pembaca</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($renungans as $r)
                    <tr>
                        <td>
                            <strong style="color: var(--color-heading);">{{ $r->judul }}</strong>
                            <div style="font-size: 0.775rem; color: var(--color-text-secondary);">
                                Penulis: {{ $r->author->name ?? 'Romo Paroki' }}
                            </div>
                        </td>
                        <td>
                            @if($r->ayat_bacaan)
                                <span class="badge-paroki badge-utama">{{ $r->ayat_bacaan }}</span>
                            @else
                                <span style="color: var(--color-text-secondary);">-</span>
                            @endif
                        </td>
                        <td style="white-space: nowrap;">{{ $r->tanggal_renungan ? $r->tanggal_renungan->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($r->status === 'published')
                                <span class="badge-paroki badge-published">Diterbitkan</span>
                            @else
                                <span class="badge-paroki badge-draft">Arsip</span>
                            @endif
                        </td>
                        <td>{{ number_format($r->view_count) }} kali</td>
                        <td style="text-align: right;">
                            <div class="table-actions-cell">
                                <a href="{{ route('romo.renungan.edit', $r->id) }}" class="btn-paroki btn-secondary btn-xs" title="Edit Renungan">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('romo.renungan.destroy', $r->id) }}" method="POST" data-confirm="Hapus naskah renungan ini?" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-paroki btn-ghost-danger btn-xs" title="Hapus">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada naskah renungan yang ditulis. Klik tombol "Tulis Renungan Baru".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $renungans->links('vendor.pagination.paroki') }}
</div>
@endsection
