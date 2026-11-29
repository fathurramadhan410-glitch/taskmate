@extends('layouts.app')

@section('title', 'Aplikasi SIAKAD')
@section('subtitle', 'Kelola aplikasi SIAKAD yang ditampilkan kepada pengguna')

@section('content')
@php
    $apps = $apps ?? collect();
    $q = $q ?? request('q');
    $tagPresets = ['E-Learning', 'Sistem Akademik', 'Umum', 'Keuangan', 'Perpustakaan', 'Kemahasiswaan'];

    // Warna pil kategori mengikuti pratinjau yang divalidasi
    $warnaTag = [
        'E-Learning'      => 'siakadadm-tag-emerald',
        'Sistem Akademik' => 'siakadadm-tag-blue',
        'Umum'            => 'siakadadm-tag-slate',
        'Keuangan'        => 'siakadadm-tag-amber',
        'Perpustakaan'    => 'siakadadm-tag-rose',
        'Kemahasiswaan'   => 'siakadadm-tag-teal',
    ];
    $kelasTag = function ($tag) use ($warnaTag) {
        $kunci = trim((string) $tag);
        return $warnaTag[$kunci] ?? 'siakadadm-tag-slate';
    };
@endphp

<style>
    /* ====== Halaman Aplikasi SIAKAD — semua kelas berawalan siakadadm- ====== */

    /* ---- Panel daftar (toolbar + jumlah + baris) ---- */
    .siakadadm-panel{background:#fff;border:1px solid #e5e7eb;border-radius:16px;box-shadow:0 1px 2px rgba(15,23,42,.06);overflow:hidden;}
    .siakadadm-toolbar{display:flex;flex-direction:column;gap:12px;padding:16px 20px;border-bottom:1px solid #f1f5f9;}
    @media (min-width:768px){.siakadadm-toolbar{flex-direction:row;align-items:center;}}
    .siakadadm-searchform{display:flex;flex-wrap:wrap;align-items:center;gap:8px;width:100%;min-width:0;}
    @media (min-width:768px){.siakadadm-searchform{max-width:520px;flex-wrap:nowrap;}}
    .siakadadm-searchbox{position:relative;flex:1 1 auto;min-width:0;}
    .siakadadm-searchbox svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);pointer-events:none;color:#9ca3af;}
    .siakadadm-searchbox input{width:100%;border:1px solid #e5e7eb;background:#f8fafc;border-radius:12px;padding:10px 14px 10px 38px;font-size:13.5px;color:#1e293b;outline:none;font-family:inherit;transition:border-color .15s ease,box-shadow .15s ease;}
    .siakadadm-searchbox input:focus{border-color:#3b82f6;box-shadow:0 0 0 4px rgba(59,130,246,.1);}
    .siakadadm-searchbox input::placeholder{color:#9ca3af;}
    .siakadadm-btn-tambah{margin-left:0;flex-shrink:0;}
    @media (min-width:768px){.siakadadm-btn-tambah{margin-left:auto;}}
    .siakadadm-countstrip{padding:10px 20px;background:#f8fafc;border-bottom:1px solid #cbd5e1;font-size:12px;color:#64748b;}
    .siakadadm-countstrip b{color:#334155;font-weight:700;}

    /* ---- Daftar aplikasi berbentuk baris bernomor (garis tegas + zebra striping) ---- */
    .siakadadm-rows{display:flex;flex-direction:column;}
    .siakadadm-row{display:flex;align-items:flex-start;gap:14px;padding:14px 20px;background:#ffffff;border-top:1px solid #cbd5e1;transition:background-color .15s ease;}
    .siakadadm-row:first-child{border-top:0;}
    .siakadadm-row:nth-child(even){background:#f8fafc;}
    .siakadadm-row:hover{background:#eff6ff;}
    .siakadadm-no{width:30px;height:30px;border-radius:10px;background:#eff6ff;color:#1d4ed8;font-size:13px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:9px;box-shadow:inset 0 0 0 1px #bfdbfe;}
    .siakadadm-logo{width:48px;height:48px;border-radius:12px;object-fit:contain;background:#fff;padding:4px;box-shadow:0 0 0 1px #e2e8f0;flex-shrink:0;}
    .siakadadm-logo-initial{display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#64748b,#334155);color:#fff;font-size:18px;font-weight:700;flex-shrink:0;box-shadow:0 1px 3px rgba(15,23,42,.15);}
    .siakadadm-rowmain{flex:1 1 auto;min-width:0;padding-top:2px;}
    .siakadadm-rowtop{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
    .siakadadm-rowtop h3{margin:0;font-size:14px;font-weight:700;color:#1e293b;line-height:1.35;word-break:break-word;}
    .siakadadm-item-tag{display:inline-flex;padding:2px 10px;border-radius:999px;font-size:11px;font-weight:600;line-height:1.6;white-space:nowrap;}
    .siakadadm-tag-emerald{background:#ecfdf5;color:#047857;box-shadow:inset 0 0 0 1px #a7f3d0;}
    .siakadadm-tag-blue{background:#eff6ff;color:#1d4ed8;box-shadow:inset 0 0 0 1px #bfdbfe;}
    .siakadadm-tag-slate{background:#f1f5f9;color:#475569;box-shadow:inset 0 0 0 1px #e2e8f0;}
    .siakadadm-tag-amber{background:#fffbeb;color:#b45309;box-shadow:inset 0 0 0 1px #fde68a;}
    .siakadadm-tag-rose{background:#fff1f2;color:#be123c;box-shadow:inset 0 0 0 1px #fecdd3;}
    .siakadadm-tag-teal{background:#f0fdfa;color:#0f766e;box-shadow:inset 0 0 0 1px #99f6e4;}
    .siakadadm-rowhost{display:flex;align-items:center;gap:6px;margin-top:5px;font-size:11.5px;color:#9ca3af;min-width:0;}
    .siakadadm-rowhost svg{flex-shrink:0;}
    .siakadadm-item-link{color:#0369a1;font-weight:600;text-decoration:none;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .siakadadm-item-link:hover{color:#075985;text-decoration:underline;}
    .siakadadm-rowdesc{margin:6px 0 0;font-size:12px;color:#64748b;line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
    .siakadadm-rowdesc.kosong{font-style:italic;color:#94a3b8;}
    .siakadadm-rowaksi{flex-shrink:0;display:flex;gap:8px;margin-top:9px;}
    .siakadadm-rowaksi .siakadadm-btn{padding:8px 14px;font-size:12px;border-radius:8px;}
    @media (max-width:639px){
        .siakadadm-row{flex-wrap:wrap;}
        .siakadadm-no{margin-top:2px;}
        .siakadadm-rowmain{flex:1 1 0;min-width:0;}
        .siakadadm-rowaksi{width:100%;margin-top:10px;}
        .siakadadm-rowaksi .siakadadm-btn{flex:1 1 0;}
    }

    /* ---- Kosong ---- */
    .siakadadm-kosong{margin:20px;border:2px dashed #cbd5e1;border-radius:16px;padding:40px 24px;text-align:center;background:#fff;}
    .siakadadm-kosong strong{display:block;font-size:14px;color:#334155;margin-bottom:4px;}
    .siakadadm-kosong p{margin:0;font-size:12px;color:#9ca3af;}

    /* ---- Tombol ---- */
    .siakadadm-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:12px;padding:10px 18px;font-size:14px;font-weight:600;line-height:1.2;font-family:inherit;cursor:pointer;text-decoration:none;border:1px solid transparent;transition:background-color .15s ease,border-color .15s ease,color .15s ease;}
    .siakadadm-btn svg{flex-shrink:0;}
    .siakadadm-btn-primer{background:linear-gradient(180deg,#3b82f6,#2563eb);color:#fff;box-shadow:0 4px 10px rgba(37,99,235,.25);}
    .siakadadm-btn-primer:hover{background:linear-gradient(180deg,#2563eb,#1d4ed8);}
    .siakadadm-btn-outline{background:#fff;border-color:#cbd5e1;color:#475569;}
    .siakadadm-btn-outline:hover{background:#f1f5f9;}
    .siakadadm-btn-kecil{padding:9px 14px;font-size:13px;}
    .siakadadm-btn-danger{background:#dc2626;color:#fff;}
    .siakadadm-btn-danger:hover{background:#b91c1c;}
    .siakadadm-btn-edit{background:#fff;border-color:#e5e7eb;color:#475569;}
    .siakadadm-btn-edit:hover{border-color:#93c5fd;background:#eff6ff;color:#1d4ed8;}
    .siakadadm-btn-hapus{background:rgba(254,242,242,.5);border-color:#fecaca;color:#dc2626;}
    .siakadadm-btn-hapus:hover{background:#fef2f2;}
    .siakadadm-btn[disabled]{opacity:.55;cursor:not-allowed;box-shadow:none;}

    /* ---- Field form (dipakai modal tambah & edit) ---- */
    .siakadadm-grid{display:grid;grid-template-columns:1fr;gap:20px;margin-top:20px;}
    @media (min-width:640px){.siakadadm-grid{grid-template-columns:1fr 1fr;}}
    .siakadadm-span2{grid-column:1 / -1;}
    .siakadadm-field label{display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;}
    .siakadadm-field label b{color:#ef4444;font-weight:700;}
    .siakadadm-input{display:block;width:100%;border:1px solid #cbd5e1;border-radius:12px;padding:12px 16px;font-size:14px;color:#1e293b;background:#fff;font-family:inherit;transition:border-color .15s ease,box-shadow .15s ease;}
    textarea.siakadadm-input{resize:none;min-height:96px;line-height:1.5;}
    .siakadadm-input:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 4px rgba(59,130,246,.1);}
    .siakadadm-input::placeholder{color:#9ca3af;}
    .siakadadm-hint{display:block;font-size:12px;color:#94a3b8;margin-top:6px;}
    .siakadadm-file{display:block;cursor:pointer;}
    .siakadadm-file input[type="file"]{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;}
    .siakadadm-filebox{display:flex;align-items:center;gap:12px;border:2px dashed #cbd5e1;border-radius:12px;padding:12px 16px;background:#f8fafc;transition:border-color .15s ease,background-color .15s ease;}
    .siakadadm-file:hover .siakadadm-filebox,.siakadadm-file:focus-within .siakadadm-filebox{border-color:#60a5fa;background:#eff6ff;}
    .siakadadm-fileicon{width:40px;height:40px;border-radius:10px;background:#fff;color:#3b82f6;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 0 0 1px #e2e8f0;}
    .siakadadm-filetext{min-width:0;flex:1 1 auto;}
    .siakadadm-filetext strong{display:block;font-size:13px;font-weight:600;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .siakadadm-filetext small{display:block;font-size:11px;color:#9ca3af;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .siakadadm-logonow{display:flex;align-items:center;gap:12px;border:1px solid #e5e7eb;background:#f8fafc;border-radius:12px;padding:10px 12px;margin-bottom:10px;}
    .siakadadm-logonow img{width:44px;height:44px;object-fit:contain;background:#fff;border-radius:8px;box-shadow:0 0 0 1px #e2e8f0;padding:3px;flex-shrink:0;}
    .siakadadm-logonow strong{display:block;font-size:13px;font-weight:600;color:#334155;}
    .siakadadm-logonow small{display:block;font-size:11px;color:#9ca3af;margin-top:2px;}
    .siakadadm-logokosong{display:block;font-size:12px;font-style:italic;color:#9ca3af;margin-bottom:10px;}
    .siakadadm-chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px;}
    .siakadadm-chip{padding:6px 14px;border-radius:999px;border:1px solid #e5e7eb;background:#fff;color:#64748b;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;transition:background-color .15s ease,border-color .15s ease,color .15s ease;}
    .siakadadm-chip:hover{border-color:#93c5fd;background:#eff6ff;color:#2563eb;}
    .siakadadm-chip.is-pilih{background:#2563eb;border-color:#2563eb;color:#fff;box-shadow:0 1px 3px rgba(37,99,235,.3);}
    .siakadadm-inputwrap{position:relative;}
    .siakadadm-inputwrap > svg{position:absolute;left:16px;top:50%;transform:translateY(-50%);pointer-events:none;color:#94a3b8;}
    .siakadadm-inputwrap .siakadadm-input{padding-left:44px;}
    .siakadadm-info{display:flex;align-items:flex-start;gap:10px;background:#eff6ff;border:1px solid #dbeafe;border-radius:12px;padding:12px 16px;font-size:13px;line-height:1.6;color:#1e40af;}
    .siakadadm-info svg{flex-shrink:0;margin-top:2px;}
    .siakadadm-errors{background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:12px 14px;margin-bottom:16px;}
    .siakadadm-errors strong{display:block;font-size:13px;color:#b91c1c;margin-bottom:4px;}
    .siakadadm-errors ul{margin:0;padding-left:18px;}
    .siakadadm-errors li{font-size:13px;color:#b91c1c;}

    /* ---- Modal (anti-overflow) ---- */
    .siakadadm-overlay{position:fixed;inset:0;z-index:1000;background:rgba(15,23,42,.55);display:none;}
    .siakadadm-overlay.is-aktif{display:flex;align-items:flex-end;justify-content:center;}
    .siakadadm-modal{background:#fff;width:100%;max-height:92vh;display:flex;flex-direction:column;overflow:hidden;border-radius:16px 16px 0 0;box-shadow:0 24px 60px rgba(15,23,42,.28);}
    .siakadadm-modal-sm{max-width:430px;}
    .siakadadm-modal-wide{max-width:600px;}
    @media (min-width:640px){
        .siakadadm-overlay.is-aktif{align-items:center;padding:16px;}
        .siakadadm-modal{max-height:calc(100vh - 32px);border-radius:16px;}
    }
    .siakadadm-formwrap{display:flex;flex-direction:column;flex:1 1 auto;min-height:0;}
    .siakadadm-modalhead{flex-shrink:0;display:flex;align-items:center;gap:12px;padding:16px 24px;border-bottom:1px solid #f1f5f9;}
    .siakadadm-modalicon{width:40px;height:40px;border-radius:12px;background:#eff6ff;color:#2563eb;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;}
    .siakadadm-modalhead-title{min-width:0;flex:1 1 auto;}
    .siakadadm-modalhead h3{margin:0;font-size:15px;font-weight:700;color:#1e293b;}
    .siakadadm-modalhead p{margin:2px 0 0;font-size:12px;color:#9ca3af;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .siakadadm-x{flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:0;background:transparent;color:#9ca3af;cursor:pointer;transition:background-color .15s ease,color .15s ease;}
    .siakadadm-x:hover{background:#f1f5f9;color:#475569;}
    .siakadadm-modalbody{flex:1 1 auto;min-height:0;overflow-y:auto;padding:20px 24px;-webkit-overflow-scrolling:touch;}
    .siakadadm-modalfoot{flex-shrink:0;display:flex;justify-content:flex-end;gap:10px;padding:14px 24px;border-top:1px solid #f1f5f9;background:#fff;}
    .siakadadm-modalbody .siakadadm-info{margin-bottom:16px;}
    .siakadadm-modalbody .siakadadm-grid{margin-top:16px;}

    /* ---- Modal hapus ---- */
    .siakadadm-hapusrow{display:flex;align-items:center;gap:12px;border:1px solid #e5e7eb;border-radius:12px;padding:10px 12px;}
    .siakadadm-hapuslogo{width:44px;height:44px;border-radius:10px;object-fit:contain;background:#fff;padding:3px;box-shadow:0 0 0 1px #e2e8f0;flex-shrink:0;}
    .siakadadm-hapusawal{width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,#64748b,#334155);color:#fff;font-weight:700;font-size:16px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;}
    .siakadadm-hapusinfo{flex:1 1 auto;min-width:0;}
    .siakadadm-hapusinfo strong{display:block;font-size:13.5px;color:#1e293b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .siakadadm-hapusinfo small{display:block;font-size:12px;color:#9ca3af;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-top:1px;}
    .siakadadm-hapusnote{margin:12px 0 0;font-size:13.5px;color:#64748b;line-height:1.6;}
    .siakadadm-hapusnote b{color:#334155;font-weight:600;}

    /* ---- Kotak persetujuan (centang wajib) ---- */
    .siakadadm-agree{display:flex;align-items:flex-start;gap:10px;border:1px solid #bfdbfe;background:#eff6ff;border-radius:12px;padding:12px 14px;margin-top:16px;cursor:pointer;transition:border-color .15s ease,background-color .15s ease;}
    .siakadadm-agree:hover{border-color:#93c5fd;}
    .siakadadm-agree input{width:16px;height:16px;margin-top:2px;accent-color:#2563eb;cursor:pointer;flex-shrink:0;}
    .siakadadm-agree span{font-size:12.5px;color:#1e40af;line-height:1.6;user-select:none;}
    .siakadadm-agree span b{font-weight:700;}
    .siakadadm-agree.is-setuju{border-color:#6ee7b7;background:#ecfdf5;}
    .siakadadm-agree.is-setuju span{color:#065f46;}
    .siakadadm-agree.is-danger{border-color:#fecaca;background:#fef2f2;}
    .siakadadm-agree.is-danger:hover{border-color:#fca5a5;}
    .siakadadm-agree.is-danger input{accent-color:#dc2626;}
    .siakadadm-agree.is-danger span{color:#b91c1c;}
    .siakadadm-agree.is-danger.is-setuju{border-color:#fca5a5;background:#fee2e2;}
    .siakadadm-agree.is-danger.is-setuju span{color:#7f1d1d;}
</style>

{{-- ===== Panel Daftar Aplikasi (toolbar + jumlah + baris bernomor) ===== --}}
<div class="siakadadm-panel">
    <div class="siakadadm-toolbar">
        <form class="siakadadm-searchform" method="GET" action="{{ route('admin.siakad') }}">
            <div class="siakadadm-searchbox">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau kategori…" aria-label="Cari aplikasi">
            </div>
            <button type="submit" class="siakadadm-btn siakadadm-btn-outline siakadadm-btn-kecil">Cari</button>
            @if(trim((string)$q) !== '')
                <a href="{{ route('admin.siakad') }}" class="siakadadm-btn siakadadm-btn-outline siakadadm-btn-kecil">Reset</a>
            @endif
        </form>
        <button type="button" id="siakadadmBtnTambah" class="siakadadm-btn siakadadm-btn-primer siakadadm-btn-tambah">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M10 4v4"/><path d="M2 8h20"/><path d="M6 4v4"/><line x1="12" y1="12" x2="12" y2="18"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
            Tambah Aplikasi
        </button>
    </div>

    <div class="siakadadm-countstrip">
        <b>{{ $apps->count() }}</b>
        @if(trim((string)$q) !== '')
            aplikasi cocok dengan pencarian “{{ $q }}”
        @else
            aplikasi terdaftar
        @endif
    </div>

    @if($apps->isEmpty())
        <div class="siakadadm-kosong">
            <strong>Belum ada aplikasi terdaftar</strong>
            <p>Tambahkan aplikasi pertama melalui tombol “Tambah Aplikasi” di atas.</p>
        </div>
    @else
        <div class="siakadadm-rows">
            @foreach($apps as $app)
                @php
                    $tagTampil = trim((string)($app->tag ?? '')) !== '' ? $app->tag : 'Umum';
                    $hostTampil = !empty($app->url) ? (parse_url($app->url, PHP_URL_HOST) ?: $app->url) : null;
                     $logoUrl = (string) ($app->logo_url ?? '');
                    $deskripsiBersih = trim((string)($app->deskripsi ?? ''));
                    $inisial = strtoupper(\Illuminate\Support\Str::substr(trim((string)($app->nama ?? '')) ?: 'A', 0, 1));
                @endphp
                <div class="siakadadm-row">
                    <span class="siakadadm-no">{{ $loop->iteration }}</span>
                    @if($logoUrl !== '')
                        <img class="siakadadm-logo" src="{{ $logoUrl }}" alt="Logo {{ $app->nama }}">
                    @else
                        <span class="siakadadm-logo-initial">{{ $inisial }}</span>
                    @endif
                    <div class="siakadadm-rowmain">
                        <div class="siakadadm-rowtop">
                            <h3>{{ $app->nama }}</h3>
                            <span class="siakadadm-item-tag {{ $kelasTag($tagTampil) }}">{{ $tagTampil }}</span>
                        </div>
                        <div class="siakadadm-rowhost">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 1 1 0 10h-2"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                            @if($hostTampil)
                                <a class="siakadadm-item-link" href="{{ $app->url }}" target="_blank" rel="noopener">{{ $hostTampil }}</a>
                            @else
                                <span>Tanpa tautan</span>
                            @endif
                        </div>
                        <p class="siakadadm-rowdesc{{ $deskripsiBersih === '' ? ' kosong' : '' }}">{{ $deskripsiBersih !== '' ? $app->deskripsi : 'Tanpa deskripsi.' }}</p>
                    </div>
                    <div class="siakadadm-rowaksi">
                        <button type="button" class="siakadadm-btn siakadadm-btn-edit siakadadm-btn-edit-open"
                                data-id="{{ $app->id_siakad_app }}"
                                data-url="{{ route('admin.siakad.update', $app->id_siakad_app) }}"
                                data-nama="{{ $app->nama }}"
                                data-urlapp="{{ $app->url ?? '' }}"
                                data-deskripsi="{{ $app->deskripsi ?? '' }}"
                                data-tag="{{ $tagTampil }}"
                                data-urutan="{{ $app->urutan ?? '' }}"
                                data-logo="{{ $logoUrl }}">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            Edit
                        </button>
                        <button type="button" class="siakadadm-btn siakadadm-btn-hapus siakadadm-btn-hapus-open"
                                data-url="{{ route('admin.siakad.hapus', $app->id_siakad_app) }}"
                                data-nama="{{ $app->nama }}"
                                data-logo="{{ $logoUrl }}"
                                data-inisial="{{ $inisial }}"
                                data-meta="{{ $tagTampil }}{{ $hostTampil ? ' · ' . $hostTampil : '' }}">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            Hapus
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- ===== Modal Tambah Aplikasi (bentuk sama seperti modal Edit + kotak persetujuan) ===== --}}
<div class="siakadadm-overlay" id="siakadadmTambahOverlay" role="dialog" aria-modal="true" aria-labelledby="siakadadmTambahTitle">
    <div class="siakadadm-modal siakadadm-modal-wide">
        <div class="siakadadm-modalhead">
            <span class="siakadadm-modalicon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M10 4v4"/><path d="M2 8h20"/><path d="M6 4v4"/></svg>
            </span>
            <div class="siakadadm-modalhead-title">
                <h3 id="siakadadmTambahTitle">Tambah Aplikasi Baru</h3>
                <p>Aplikasi langsung tampil di daftar</p>
            </div>
            <button type="button" class="siakadadm-x" data-modal-close aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="siakadadmFormTambah" class="siakadadm-formwrap" action="{{ route('admin.siakad.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="form_jenis" value="tambah">
            <div class="siakadadm-modalbody">
                @if($errors->any() && old('form_jenis') !== 'edit')
                    <div class="siakadadm-errors" role="alert">
                        <strong>Periksa kembali isian berikut:</strong>
                        <ul>
                            @foreach($errors->all() as $pesanError)
                                <li>{{ $pesanError }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="siakadadm-info">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    <span>Aplikasi yang disimpan akan langsung muncul di daftar aplikasi sesuai urutan yang dipilih.</span>
                </div>

                <div class="siakadadm-grid">
                    <div class="siakadadm-field">
                        <label for="siakadadmNama">Nama Aplikasi <b>*</b></label>
                        <input type="text" id="siakadadmNama" class="siakadadm-input" name="nama" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: SIP Poliban">
                    </div>

                    <div class="siakadadm-field">
                        <label for="siakadadmUrl">Tautan (URL)</label>
                        <input type="text" id="siakadadmUrl" class="siakadadm-input" name="url" value="{{ old('url') }}" maxlength="255" placeholder="https://sip.poliban.ac.id" inputmode="url">
                    </div>

                    <div class="siakadadm-field siakadadm-span2">
                        <label for="siakadadmDeskripsi">Deskripsi Singkat</label>
                        <textarea id="siakadadmDeskripsi" class="siakadadm-input" name="deskripsi" rows="3" maxlength="1000" placeholder="Jelaskan fungsi aplikasi secara singkat — contoh: Sistem informasi penjaminan mutu Poliban.">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="siakadadm-field siakadadm-span2">
                        <label>Logo Aplikasi</label>
                        <label class="siakadadm-file">
                            <input type="file" id="siakadadmLogo" name="logo" accept="image/*">
                            <span class="siakadadm-filebox">
                                <span class="siakadadm-fileicon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7"/><line x1="16" y1="5" x2="22" y2="5"/><line x1="19" y1="2" x2="19" y2="8"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                </span>
                                <span class="siakadadm-filetext">
                                    <strong id="siakadadmLogoNama">Unggah logo aplikasi</strong>
                                    <small>PNG, JPG, SVG — maks 4 MB</small>
                                </span>
                            </span>
                        </label>
                    </div>

                    <div class="siakadadm-field">
                        <label for="siakadadmUrutan">Urutan Tampil</label>
                        <input type="number" id="siakadadmUrutan" class="siakadadm-input" name="urutan" value="{{ old('urutan') }}" min="0" step="1" placeholder="Otomatis">
                        <small class="siakadadm-hint">Angka kecil tampil lebih dulu — kosongkan untuk otomatis.</small>
                    </div>

                    <div class="siakadadm-field">
                        <label for="siakadadmTag">Kategori / Tag</label>
                        <div class="siakadadm-chips" data-chipgroup="siakadadmTag">
                            @foreach($tagPresets as $tagPreset)
                                <button type="button" class="siakadadm-chip" data-tag="{{ $tagPreset }}">{{ $tagPreset }}</button>
                            @endforeach
                        </div>
                        <div class="siakadadm-inputwrap">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg>
                            <input type="text" id="siakadadmTag" class="siakadadm-input" name="tag" value="{{ old('tag') }}" list="siakadadmTagListForm" maxlength="50" placeholder="Atau ketik tag sendiri, contoh: Beasiswa" autocomplete="off">
                        </div>
                        <datalist id="siakadadmTagListForm">
                            @foreach($tagPresets as $tagPreset)
                                <option value="{{ $tagPreset }}"></option>
                            @endforeach
                        </datalist>
                        <small class="siakadadm-hint">Pilih salah satu saran di atas, atau ketik tag lain secara bebas.</small>
                    </div>
                </div>

                {{-- Kotak persetujuan — wajib dicentang sebelum menyimpan --}}
                <label class="siakadadm-agree" id="siakadadmAgreeTambah">
                    <input type="checkbox" id="siakadadmSetujuTambah">
                    <span>Saya <b>bersedia menambahkan aplikasi ini</b> serta menyetujui <b>ketentuan penggunaan</b> dan <b>kebijakan privasi</b> yang berlaku.</span>
                </label>
            </div>
            <div class="siakadadm-modalfoot">
                <button type="button" class="siakadadm-btn siakadadm-btn-outline" data-modal-close>Batal</button>
                <button type="submit" id="siakadadmBtnTambahSubmit" class="siakadadm-btn siakadadm-btn-primer" disabled>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M10 4v4"/><path d="M2 8h20"/><path d="M6 4v4"/></svg>
                    Tambah Aplikasi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Edit Aplikasi (desain tidak berubah) ===== --}}
<div class="siakadadm-overlay" id="siakadadmEditOverlay" role="dialog" aria-modal="true" aria-labelledby="siakadadmEditTitle">
    <div class="siakadadm-modal siakadadm-modal-wide">
        <div class="siakadadm-modalhead">
            <span class="siakadadm-modalicon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
            </span>
            <div class="siakadadm-modalhead-title">
                <h3 id="siakadadmEditTitle">Edit Aplikasi</h3>
                <p id="siakadadmEditSub">—</p>
            </div>
            <button type="button" class="siakadadm-x" data-modal-close aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="siakadadmFormEdit" class="siakadadm-formwrap" action="{{ route('admin.siakad.update', ':id') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="form_jenis" value="edit">
            <input type="hidden" name="id_aplikasi" id="siakadadmEditId" value="">
            <div class="siakadadm-modalbody">
                @if($errors->any() && old('form_jenis') === 'edit')
                    <div class="siakadadm-errors" role="alert">
                        <strong>Periksa kembali isian berikut:</strong>
                        <ul>
                            @foreach($errors->all() as $pesanError)
                                <li>{{ $pesanError }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="siakadadm-info">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    <span>Ubah informasi aplikasi, lalu simpan. Perubahan langsung tampil pada daftar aplikasi.</span>
                </div>

                <div class="siakadadm-grid">
                    <div class="siakadadm-field">
                        <label for="siakadadmEditNama">Nama Aplikasi <b>*</b></label>
                        <input type="text" id="siakadadmEditNama" class="siakadadm-input" name="nama" value="{{ old('form_jenis') === 'edit' ? old('nama') : '' }}" required maxlength="100">
                    </div>

                    <div class="siakadadm-field">
                        <label for="siakadadmEditUrl">Tautan (URL)</label>
                        <input type="text" id="siakadadmEditUrl" class="siakadadm-input" name="url" value="{{ old('form_jenis') === 'edit' ? old('url') : '' }}" maxlength="255" inputmode="url">
                    </div>

                    <div class="siakadadm-field siakadadm-span2">
                        <label for="siakadadmEditDeskripsi">Deskripsi Singkat</label>
                        <textarea id="siakadadmEditDeskripsi" class="siakadadm-input" name="deskripsi" rows="3" maxlength="1000">{{ old('form_jenis') === 'edit' ? old('deskripsi') : '' }}</textarea>
                    </div>

                    <div class="siakadadm-field siakadadm-span2">
                        <label>Logo Aplikasi</label>
                        <div id="siakadadmEditLogoBox" class="siakadadm-logonow" style="display:none">
                            <img id="siakadadmEditLogoImg" src="" alt="Logo saat ini">
                            <span>
                                <strong>Logo saat ini</strong>
                                <small id="siakadadmEditLogoNote">Pilih berkas lain untuk mengganti</small>
                            </span>
                        </div>
                        <span id="siakadadmEditLogoKosong" class="siakadadm-logokosong">Aplikasi ini belum memiliki logo.</span>
                        <label class="siakadadm-file">
                            <input type="file" id="siakadadmEditLogo" name="logo" accept="image/*">
                            <span class="siakadadm-filebox">
                                <span class="siakadadm-fileicon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7"/><line x1="16" y1="5" x2="22" y2="5"/><line x1="19" y1="2" x2="19" y2="8"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                </span>
                                <span class="siakadadm-filetext">
                                    <strong id="siakadadmEditLogoNama">Ganti logo (opsional)</strong>
                                    <small>PNG, JPG, SVG — maks 4 MB</small>
                                </span>
                            </span>
                        </label>
                    </div>

                    <div class="siakadadm-field">
                        <label for="siakadadmEditUrutan">Urutan Tampil</label>
                        <input type="number" id="siakadadmEditUrutan" class="siakadadm-input" name="urutan" value="{{ old('form_jenis') === 'edit' ? old('urutan') : '' }}" min="0" step="1">
                    </div>

                    <div class="siakadadm-field">
                        <label for="siakadadmEditTag">Kategori / Tag</label>
                        <div class="siakadadm-chips" data-chipgroup="siakadadmEditTag">
                            @foreach($tagPresets as $tagPreset)
                                <button type="button" class="siakadadm-chip" data-tag="{{ $tagPreset }}">{{ $tagPreset }}</button>
                            @endforeach
                        </div>
                        <div class="siakadadm-inputwrap">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg>
                            <input type="text" id="siakadadmEditTag" class="siakadadm-input" name="tag" value="{{ old('form_jenis') === 'edit' ? old('tag') : '' }}" list="siakadadmTagListEdit" maxlength="50" placeholder="Atau ketik tag sendiri…" autocomplete="off">
                        </div>
                        <datalist id="siakadadmTagListEdit">
                            @foreach($tagPresets as $tagPreset)
                                <option value="{{ $tagPreset }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                </div>
            </div>
            <div class="siakadadm-modalfoot">
                <button type="button" class="siakadadm-btn siakadadm-btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="siakadadm-btn siakadadm-btn-primer">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Hapus Aplikasi (dengan kotak centang yakin) ===== --}}
<div class="siakadadm-overlay" id="siakadadmHapusOverlay" role="dialog" aria-modal="true" aria-labelledby="siakadadmHapusTitle">
    <div class="siakadadm-modal siakadadm-modal-sm">
        <div class="siakadadm-modalhead">
            <span class="siakadadm-modalicon" style="background:#fef2f2;color:#dc2626">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </span>
            <div class="siakadadm-modalhead-title">
                <h3 id="siakadadmHapusTitle">Hapus Aplikasi?</h3>
            </div>
            <button type="button" class="siakadadm-x" data-modal-close aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="siakadadmFormHapus" action="" method="POST" class="siakadadm-formwrap">
            @csrf
            <div class="siakadadm-modalbody">
                <div class="siakadadm-hapusrow">
                    <img id="siakadadmHapusLogo" src="" alt="" class="siakadadm-hapuslogo" style="display:none">
                    <span id="siakadadmHapusAwal" class="siakadadm-hapusawal">A</span>
                    <div class="siakadadm-hapusinfo">
                        <strong id="siakadadmHapusNama">Aplikasi</strong>
                        <small id="siakadadmHapusMeta">—</small>
                    </div>
                </div>
                <p class="siakadadm-hapusnote">Aplikasi <b id="siakadadmHapusNamaTeks">“…”</b> akan dihapus permanen beserta file logonya dan tidak lagi tampil pada daftar. Tindakan ini tidak bisa dibatalkan.</p>

                {{-- Kotak centang yakin — wajib sebelum tombol hapus aktif --}}
                <label class="siakadadm-agree is-danger" id="siakadadmAgreeHapus">
                    <input type="checkbox" id="siakadadmSetujuHapus">
                    <span>Saya <b>yakin ingin menghapus aplikasi ini secara permanen</b> dan menyadari tindakan ini tidak dapat dibatalkan.</span>
                </label>
            </div>
            <div class="siakadadm-modalfoot">
                <button type="button" class="siakadadm-btn siakadadm-btn-outline" data-modal-close>Batal</button>
                <button type="submit" id="siakadadmBtnHapusSubmit" class="siakadadm-btn siakadadm-btn-danger" disabled>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                    Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        function siapkanOverlay(id) {
            var overlay = document.getElementById(id);
            if (!overlay) return { buka: function () {}, tutup: function () {} };
            function tutup() { overlay.classList.remove('is-aktif'); }
            overlay.addEventListener('click', function (e) { if (e.target === overlay) tutup(); });
            Array.prototype.forEach.call(overlay.querySelectorAll('[data-modal-close]'), function (el) {
                el.addEventListener('click', tutup);
            });
            return { buka: function () { overlay.classList.add('is-aktif'); }, tutup: tutup };
        }

        var overlayTambah = siapkanOverlay('siakadadmTambahOverlay');
        var overlayEdit = siapkanOverlay('siakadadmEditOverlay');
        var overlayHapus = siapkanOverlay('siakadadmHapusOverlay');
        var formTambah = document.getElementById('siakadadmFormTambah');
        var formEdit = document.getElementById('siakadadmFormEdit');
        var formHapus = document.getElementById('siakadadmFormHapus');
        var TEMPLATE_UPDATE = formEdit ? (formEdit.getAttribute('action') || '') : '';

        /* ---------- Elemen modal tambah ---------- */
        var btnTambah = document.getElementById('siakadadmBtnTambah');
        var tambahNama = document.getElementById('siakadadmNama');
        var tambahUrl = document.getElementById('siakadadmUrl');
        var tambahDesk = document.getElementById('siakadadmDeskripsi');
        var tambahUrut = document.getElementById('siakadadmUrutan');
        var tambahTag = document.getElementById('siakadadmTag');
        var tambahLogoInput = document.getElementById('siakadadmLogo');
        var tambahLogoNama = document.getElementById('siakadadmLogoNama');
        var setujuTambah = document.getElementById('siakadadmSetujuTambah');
        var agreeTambah = document.getElementById('siakadadmAgreeTambah');
        var btnTambahSubmit = document.getElementById('siakadadmBtnTambahSubmit');

        /* ---------- Chip kategori (dua kelompok: modal tambah & modal edit) ---------- */
        Array.prototype.forEach.call(document.querySelectorAll('[data-chipgroup]'), function (grup) {
            var input = document.getElementById(grup.getAttribute('data-chipgroup'));
            if (!input) return;
            function segarkan() {
                var nilai = input.value.trim().toLowerCase();
                Array.prototype.forEach.call(grup.querySelectorAll('.siakadadm-chip'), function (chip) {
                    chip.classList.toggle('is-pilih', (chip.getAttribute('data-tag') || '').toLowerCase() === nilai);
                });
            }
            Array.prototype.forEach.call(grup.querySelectorAll('.siakadadm-chip'), function (chip) {
                chip.addEventListener('click', function () {
                    input.value = chip.getAttribute('data-tag') || '';
                    segarkan();
                });
            });
            input.addEventListener('input', segarkan);
            segarkan();
        });

        function segarkanChipGrup(idInput) {
            var input = document.getElementById(idInput);
            if (input) input.dispatchEvent(new Event('input'));
        }

        /* ---------- Nama berkas logo (modal tambah) ---------- */
        if (tambahLogoInput && tambahLogoNama) {
            tambahLogoInput.addEventListener('change', function () {
                tambahLogoNama.textContent = (tambahLogoInput.files && tambahLogoInput.files.length)
                    ? tambahLogoInput.files[0].name
                    : 'Unggah logo aplikasi';
            });
        }

        /* ---------- Persetujuan tambah: centang wajib sebelum tombol aktif ---------- */
        function segarkanSetujuTambah() {
            var ok = !!(setujuTambah && setujuTambah.checked);
            if (btnTambahSubmit) btnTambahSubmit.disabled = !ok;
            if (agreeTambah) agreeTambah.classList.toggle('is-setuju', ok);
        }
        if (setujuTambah) setujuTambah.addEventListener('change', segarkanSetujuTambah);
        segarkanSetujuTambah();

        /* ---------- Persetujuan hapus: centang wajib sebelum tombol aktif ---------- */
        var setujuHapus = document.getElementById('siakadadmSetujuHapus');
        var agreeHapus = document.getElementById('siakadadmAgreeHapus');
        var btnHapusSubmit = document.getElementById('siakadadmBtnHapusSubmit');
        function segarkanSetujuHapus() {
            var ok = !!(setujuHapus && setujuHapus.checked);
            if (btnHapusSubmit) btnHapusSubmit.disabled = !ok;
            if (agreeHapus) agreeHapus.classList.toggle('is-setuju', ok);
        }
        if (setujuHapus) setujuHapus.addEventListener('change', segarkanSetujuHapus);
        segarkanSetujuHapus();

        /* ---------- Buka modal tambah ---------- */
        function bukaTambah(denganReset) {
            if (denganReset) {
                if (tambahNama) tambahNama.value = '';
                if (tambahUrl) tambahUrl.value = '';
                if (tambahDesk) tambahDesk.value = '';
                if (tambahUrut) tambahUrut.value = '';
                if (tambahTag) tambahTag.value = '';
                if (tambahLogoInput) tambahLogoInput.value = '';
                if (tambahLogoNama) tambahLogoNama.textContent = 'Unggah logo aplikasi';
                segarkanChipGrup('siakadadmTag');
            }
            if (setujuTambah) setujuTambah.checked = false;
            segarkanSetujuTambah();
            overlayTambah.buka();
            if (tambahNama) setTimeout(function () { tambahNama.focus(); }, 60);
        }

        if (btnTambah) {
            btnTambah.addEventListener('click', function () { bukaTambah(true); });
        }

        /* ---------- Modal Edit ---------- */
        var editSub = document.getElementById('siakadadmEditSub');
        var editNama = document.getElementById('siakadadmEditNama');
        var editUrl = document.getElementById('siakadadmEditUrl');
        var editDesk = document.getElementById('siakadadmEditDeskripsi');
        var editTag = document.getElementById('siakadadmEditTag');
        var editUrut = document.getElementById('siakadadmEditUrutan');
        var editId = document.getElementById('siakadadmEditId');
        var editLogoBox = document.getElementById('siakadadmEditLogoBox');
        var editLogoImg = document.getElementById('siakadadmEditLogoImg');
        var editLogoKosong = document.getElementById('siakadadmEditLogoKosong');
        var editLogoInput = document.getElementById('siakadadmEditLogo');
        var editLogoNama = document.getElementById('siakadadmEditLogoNama');
        var editLogoNote = document.getElementById('siakadadmEditLogoNote');

        if (editLogoInput) {
            editLogoInput.addEventListener('change', function () {
                if (editLogoInput.files && editLogoInput.files.length) {
                    if (editLogoNama) editLogoNama.textContent = editLogoInput.files[0].name;
                    if (editLogoNote) editLogoNote.textContent = 'Akan diganti dengan: ' + editLogoInput.files[0].name;
                } else {
                    if (editLogoNama) editLogoNama.textContent = 'Ganti logo (opsional)';
                    if (editLogoNote) editLogoNote.textContent = 'Pilih berkas lain untuk mengganti';
                }
            });
        }

        function isiEdit(data) {
            if (formEdit) formEdit.action = (data.url || '').split(':id').join(data.id || '');
            if (editId) editId.value = data.id || '';
            if (editSub) editSub.textContent = data.nama || '—';
            if (editNama) editNama.value = data.nama || '';
            if (editUrl) editUrl.value = data.urlapp || '';
            if (editDesk) editDesk.value = data.deskripsi || '';
            if (editTag) editTag.value = data.tag || '';
            if (editUrut) editUrut.value = data.urutan || '';
            if (editLogoBox && editLogoKosong) {
                if (data.logo) {
                    if (editLogoImg) editLogoImg.src = data.logo;
                    editLogoBox.style.display = 'flex';
                    editLogoKosong.style.display = 'none';
                } else {
                    editLogoBox.style.display = 'none';
                    editLogoKosong.style.display = 'block';
                }
            }
            if (editLogoInput) editLogoInput.value = '';
            if (editLogoNama) editLogoNama.textContent = 'Ganti logo (opsional)';
            if (editLogoNote) editLogoNote.textContent = 'Pilih berkas lain untuk mengganti';
            segarkanChipGrup('siakadadmEditTag');
        }

        Array.prototype.forEach.call(document.querySelectorAll('.siakadadm-btn-edit-open'), function (btn) {
            btn.addEventListener('click', function () {
                isiEdit({
                    id: btn.getAttribute('data-id'),
                    url: btn.getAttribute('data-url'),
                    nama: btn.getAttribute('data-nama'),
                    urlapp: btn.getAttribute('data-urlapp'),
                    deskripsi: btn.getAttribute('data-deskripsi'),
                    tag: btn.getAttribute('data-tag'),
                    urutan: btn.getAttribute('data-urutan'),
                    logo: btn.getAttribute('data-logo')
                });
                overlayEdit.buka();
                if (editNama) setTimeout(function () { editNama.focus(); }, 60);
            });
        });

        /* ---------- Modal Hapus ---------- */
        var hapusLogo = document.getElementById('siakadadmHapusLogo');
        var hapusAwal = document.getElementById('siakadadmHapusAwal');
        var hapusNama = document.getElementById('siakadadmHapusNama');
        var hapusNamaTeks = document.getElementById('siakadadmHapusNamaTeks');
        var hapusMeta = document.getElementById('siakadadmHapusMeta');

        if (hapusLogo) {
            hapusLogo.addEventListener('error', function () {
                hapusLogo.style.display = 'none';
                if (hapusAwal) hapusAwal.style.display = 'inline-flex';
            });
        }

        Array.prototype.forEach.call(document.querySelectorAll('.siakadadm-btn-hapus-open'), function (btn) {
            btn.addEventListener('click', function () {
                var nama = (btn.getAttribute('data-nama') || 'Aplikasi').trim();
                var logo = (btn.getAttribute('data-logo') || '').trim();
                if (formHapus) formHapus.action = btn.getAttribute('data-url') || '';
                if (hapusNama) hapusNama.textContent = nama;
                if (hapusNamaTeks) hapusNamaTeks.textContent = '\u201C' + nama + '\u201D';
                if (hapusMeta) hapusMeta.textContent = btn.getAttribute('data-meta') || '—';
                if (hapusLogo && hapusAwal) {
                    if (logo !== '') {
                        hapusLogo.src = logo;
                        hapusLogo.style.display = 'block';
                        hapusAwal.style.display = 'none';
                    } else {
                        hapusAwal.textContent = (btn.getAttribute('data-inisial') || nama.charAt(0) || 'A').toUpperCase();
                        hapusLogo.style.display = 'none';
                        hapusAwal.style.display = 'inline-flex';
                    }
                }
                if (setujuHapus) setujuHapus.checked = false;
                segarkanSetujuHapus();
                overlayHapus.buka();
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                overlayTambah.tutup();
                overlayEdit.tutup();
                overlayHapus.tutup();
            }
        });

        /* ---------- Kembalikan modal bila simpan gagal validasi ---------- */
        var OLD = @json(old());
        if (OLD && OLD.form_jenis === 'edit') {
            isiEdit({
                id: OLD.id_aplikasi || '',
                url: TEMPLATE_UPDATE,
                nama: OLD.nama || '',
                urlapp: OLD.url || '',
                deskripsi: OLD.deskripsi || '',
                tag: OLD.tag || '',
                urutan: OLD.urutan || '',
                logo: ''
            });
            overlayEdit.buka();
        } else if (OLD && OLD.form_jenis === 'tambah') {
            bukaTambah(false);
        }
    })();
</script>
@endsection