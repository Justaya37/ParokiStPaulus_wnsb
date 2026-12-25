@extends('layouts.public')

@section('title', 'Informasi Pelayanan Sakramen - Paroki Santo Paulus Wonosobo')

@section('content')
<!-- Header -->
<div class="public-page-header">
    <div class="container">
        <span class="public-header-badge">Liturgi &amp; Katekese</span>
        <h1>Informasi &amp; Panduan 7 Sakramen</h1>
        <p>
            Pedoman katekese, persyaratan berkas fisik, dan alur prosedur pelayanan sakramental di Paroki Santo Paulus Wonosobo.
        </p>
    </div>
</div>

<div class="container section-py">
    <!-- Notice Card -->
    <div class="card-surface" style="margin-bottom: 2.5rem; border-left: 3px solid var(--color-primary); padding: 1.5rem;">
        <div style="display: flex; gap: 1rem; align-items: flex-start;">
            <i class="fa-solid fa-circle-info" style="font-size: 1.4rem; color: var(--color-accent); margin-top: 0.2rem;"></i>
            <div>
                <h4 style="font-size: 1.075rem; margin-bottom: 0.3rem; color: var(--color-heading);">Pelayanan Pastoral Tatap Muka</h4>
                <p style="font-size: 0.925rem; color: var(--color-text-secondary); margin: 0; line-height: 1.65;">
                    Demi menjamin ketertiban kanonik hukum Gereja Katolik dan perlindungan data pribadi umat, seluruh pendaftaran, wawancara kanonik, dan verifikasi berkas sakramen dilakukan secara langsung <strong>tatap muka</strong> di Kantor Sekretariat Paroki Santo Paulus Wonosobo atau melalui Ketua Lingkungan setempat.
                </p>
                <div style="margin-top: 0.85rem;">
                    @php
                        $waLinkSakramen = $profilParoki?->whatsapp_link ?? 'https://wa.me/6281234567890?text=' . urlencode('Halo Sekretariat Paroki Santo Paulus Wonosobo, saya ingin bertanya...');
                    @endphp
                    <a href="{{ $waLinkSakramen }}" target="_blank" rel="noopener noreferrer" class="btn-paroki btn-whatsapp btn-sm">
                        <i class="fa-brands fa-whatsapp"></i> Konsultasi Layanan via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 7 Sakramen Cards -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        @foreach($sakramens as $sk)
            <div class="card-paroki" style="border-top: 3px solid var(--color-primary); padding: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; flex-wrap: wrap; gap: 0.5rem;">
                    <span class="badge-paroki badge-utama">Sakramen Gereja #{{ $sk->urutan }}</span>
                    @if($sk->kontak_layanan)
                        <span style="font-size: 0.825rem; color: var(--color-text-secondary);">
                            <i class="fa-solid fa-phone" style="color: var(--color-accent);"></i> {{ $sk->kontak_layanan }}
                        </span>
                    @endif
                </div>

                <h2 style="font-size: 1.65rem; margin-bottom: 0.75rem; color: var(--color-heading);">{{ $sk->nama_sakramen }}</h2>

                <!-- Pengantar Teologis -->
                <div style="font-size: 0.975rem; line-height: 1.7; color: var(--color-text-primary); margin-bottom: 1.5rem; font-style: italic; background-color: var(--color-surface-subtle); padding: 1rem 1.15rem; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                    "{{ $sk->deskripsi_teologis }}"
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 1.5rem;">
                    <!-- Persyaratan Fisik -->
                    <div style="background-color: var(--color-surface-subtle); border: 1px solid var(--color-border); padding: 1.25rem; border-radius: var(--radius-md);">
                        <h4 style="font-size: 1rem; color: var(--color-heading); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fa-solid fa-clipboard-check" style="color: var(--color-accent);"></i> Persyaratan Berkas Fisik:
                        </h4>
                        <div style="font-size: 0.9rem; line-height: 1.7; color: var(--color-text-primary); white-space: pre-line;">
                            {{ $sk->persyaratan }}
                        </div>
                    </div>

                    <!-- Prosedur Pelayanan -->
                    <div style="background-color: var(--color-surface-subtle); border: 1px solid var(--color-border); padding: 1.25rem; border-radius: var(--radius-md);">
                        <h4 style="font-size: 1rem; color: var(--color-heading); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fa-solid fa-list-ol" style="color: var(--color-accent);"></i> Prosedur &amp; Alur Pelayanan:
                        </h4>
                        <div style="font-size: 0.9rem; line-height: 1.7; color: var(--color-text-primary); white-space: pre-line;">
                            {{ $sk->prosedur_pelayanan }}
                        </div>
                    </div>
                </div>

                @if($sk->jadwal_pelayanan_rutin)
                    <div style="margin-top: 1.25rem; padding-top: 0.75rem; border-top: 1px dashed var(--color-border); font-size: 0.875rem; color: var(--color-text-secondary);">
                        <i class="fa-regular fa-clock" style="color: var(--color-accent); margin-right: 0.35rem;"></i>
                        <strong>Jadwal Pelaksanaan:</strong> {{ $sk->jadwal_pelayanan_rutin }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
