@extends('layouts.app')

@section('title', 'SIAKAD & E-Learning')
@section('subtitle', 'Aplikasi resmi kampus yang terhubung dengan aktivitas kuliah Anda — klik kartu aplikasi untuk membukanya di tab baru.')

@section('content')
<style>
    /* ====== v10.0 — kartu minimalis klik-penuh: logo besar tanpa kotak pembatas, judul, tag, deskripsi ====== */
    .skpub-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }
    @media (min-width: 640px)  { .skpub-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .skpub-grid { grid-template-columns: repeat(3, 1fr); } }

    .skpub-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        text-decoration: none;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, .65);
        border-radius: 22px;
        padding: 34px 26px 30px;
        color: #1e293b;
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .skpub-card:hover {
        transform: translateY(-5px);
        border-color: #cbd5e1;
        box-shadow: 0 18px 36px rgba(15, 23, 42, .09);
        text-decoration: none;
    }
    .skpub-card:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 2px;
    }
    .skpub-card:active {
        transform: translateY(-2px);
    }

    .skpub-card-nonaktif {
        cursor: not-allowed;
        opacity: .72;
        background: #f8fafc;
        box-shadow: none;
    }
    .skpub-card-nonaktif:hover {
        transform: none;
        border-color: rgba(226, 232, 240, .65);
        box-shadow: none;
    }

    /* Logo besar langsung di atas kartu tanpa kotak pembatas */
    .skpub-logo {
        width: 128px;
        height: 128px;
        flex: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform .2s ease;
    }
    .skpub-card:hover .skpub-logo {
        transform: scale(1.04);
    }
    .skpub-card-nonaktif:hover .skpub-logo {
        transform: none;
    }
    .skpub-logo img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        display: block;
    }

    /* Fallback inisial apabila admin belum mengunggah logo */
    .skpub-logo-fallback {
        width: 128px;
        height: 128px;
        flex: none;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0284c7, #1d4ed8);
        border-radius: 28px;
        color: #ffffff;
        font-size: 46px;
        font-weight: 800;
        letter-spacing: -0.02em;
        box-shadow: 0 12px 24px rgba(2, 132, 199, .22);
        transition: transform .2s ease;
    }
    .skpub-card:hover .skpub-logo-fallback {
        transform: scale(1.04);
    }
    .skpub-card-nonaktif:hover .skpub-logo-fallback {
        transform: none;
    }

    /* Nama aplikasi */
    .skpub-nama {
        margin-top: 20px;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.35;
        color: #334155;
        overflow-wrap: anywhere;
        transition: color .18s ease;
    }
    .skpub-card:hover .skpub-nama {
        color: #0f172a;
    }
    .skpub-card-nonaktif:hover .skpub-nama {
        color: #334155;
    }

    /* Tag kategori */
    .skpub-tag {
        display: inline-flex;
        align-items: center;
        margin-top: 10px;
        font-size: 11.5px;
        font-weight: 600;
        border-radius: 999px;
        padding: 4px 13px;
        border: 1px solid transparent;
    }
    .skpub-tag-emerald { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .skpub-tag-blue    { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
    .skpub-tag-slate   { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
    .skpub-tag-amber   { background: #fffbeb; color: #b45309; border-color: #fde68a; }
    .skpub-tag-rose    { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
    .skpub-tag-teal    { background: #f0fdfa; color: #0f766e; border-color: #99f6e4; }

    /* Deskripsi aplikasi */
    .skpub-desk {
        margin: 13px 0 0;
        font-size: 13.5px;
        line-height: 1.65;
        color: #64748b;
    }
    .skpub-desk-kosong {
        font-style: italic;
        color: #94a3b8;
    }
</style>

@php
    /* ---- Sumber data: hormati $apps dari controller; bila tidak ada, ambil sendiri
       dari tabel siakad_apps (model SiakadApp); tabel lama hanya sebagai cadangan ---- */
    $daftarApp = $apps ?? null;

    if ($daftarApp === null) {
        try {
            $daftarApp = \App\Models\SiakadApp::where('aktif', true)
                ->orderBy('urutan')->orderBy('nama')->orderBy('id_siakad_app')
                ->get();
        } catch (\Throwable $e) {
            $daftarApp = collect();
        }
    }

    if ($daftarApp->isEmpty()) {
        try {
            if (class_exists(\App\Models\SiakadApplication::class)) {
                $cadangan = \App\Models\SiakadApplication::where('aktif', true)
                    ->orderBy('urutan')->orderBy('nama')->get();
                if ($cadangan->isNotEmpty()) { $daftarApp = $cadangan; }
            }
        } catch (\Throwable $e) { /* diamkan — tampilkan keadaan kosong saja */ }
    }

    /* Warna pil kategori mengikuti nama tag */
    $warnaTag = [
        'E-Learning'      => 'emerald',
        'Sistem Akademik' => 'blue',
        'Umum'            => 'slate',
        'Keuangan'        => 'amber',
        'Perpustakaan'    => 'rose',
        'Kemahasiswaan'   => 'teal',
    ];
@endphp

<div class="page-toolbar">
    <div class="toolbar-left">
        <h2>Daftar Aplikasi</h2>
    </div>
</div>

@if ($daftarApp->isEmpty())
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <x-icon name="grad"/>
                <h3>Belum ada aplikasi terhubung</h3>
                <p>Administrator belum menambahkan aplikasi SIAKAD &amp; E-Learning. Silakan periksa kembali nanti.</p>
            </div>
        </div>
    </div>
@else
    <div class="skpub-grid">
        @foreach ($daftarApp as $app)
            @php
                /* URL logo: pakai accessor logo_url bila ada; bila tidak, bangun sendiri
                   dengan aturan yang sama (file unggahan ada di public/images/siakad/) */
                $logoApp = $app->logo_url ?? null;
                if (empty($logoApp) && !empty($app->logo)) {
                    $logoApp = \Illuminate\Support\Str::startsWith($app->logo, ['http://', 'https://', 'images/'])
                        ? asset($app->logo)
                        : asset('images/siakad/'.$app->logo);
                }

                $tagApp  = trim((string) ($app->tag ?? ''));
                $deskApp = trim((string) ($app->deskripsi ?? ''));
                $urlApp  = trim((string) ($app->url ?? ''));
            @endphp

            @if ($urlApp !== '')
                <a href="{{ $urlApp }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="skpub-card"
                   title="Buka {{ $app->nama }} di tab baru"
                   aria-label="Buka {{ $app->nama }} di tab baru">
                    @if ($logoApp)
                        <span class="skpub-logo"><img src="{{ $logoApp }}" alt="Logo {{ $app->nama }}"></span>
                    @else
                        <span class="skpub-logo-fallback">{{ mb_strtoupper(mb_substr(trim($app->nama), 0, 1)) }}</span>
                    @endif

                    <span class="skpub-nama">{{ $app->nama }}</span>

                    @if ($tagApp !== '')
                        <span class="skpub-tag skpub-tag-{{ $warnaTag[$tagApp] ?? 'slate' }}">{{ $tagApp }}</span>
                    @endif

                    <p class="skpub-desk {{ $deskApp === '' ? 'skpub-desk-kosong' : '' }}">
                        {{ $deskApp !== '' ? $deskApp : 'Belum ada deskripsi untuk aplikasi ini.' }}
                    </p>
                </a>
            @else
                <div class="skpub-card skpub-card-nonaktif" title="Aplikasi ini belum memiliki tautan">
                    @if ($logoApp)
                        <span class="skpub-logo"><img src="{{ $logoApp }}" alt="Logo {{ $app->nama }}"></span>
                    @else
                        <span class="skpub-logo-fallback">{{ mb_strtoupper(mb_substr(trim($app->nama), 0, 1)) }}</span>
                    @endif

                    <span class="skpub-nama">{{ $app->nama }}</span>

                    @if ($tagApp !== '')
                        <span class="skpub-tag skpub-tag-{{ $warnaTag[$tagApp] ?? 'slate' }}">{{ $tagApp }}</span>
                    @endif

                    <p class="skpub-desk {{ $deskApp === '' ? 'skpub-desk-kosong' : '' }}">
                        {{ $deskApp !== '' ? $deskApp : 'Belum ada deskripsi untuk aplikasi ini.' }}
                    </p>
                </div>
            @endif
        @endforeach
    </div>
@endif

<p class="siakad-footnote">Aplikasi di atas dikelola Politeknik Negeri Banjarmasin dan berada di luar aplikasi TaskMate.</p>
@endsection