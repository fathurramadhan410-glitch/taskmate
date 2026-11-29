@extends('layouts.app')

@section('title', 'Manajemen Akun')
@section('subtitle', 'Kelola akun mahasiswa & administrator TaskMate')

@section('content')
@php
    $akuns = $akuns ?? collect();
    $wpMap = $wpMap ?? collect();
    $q = $q ?? request('q');
    $totalSemua = (int) ($totalSemua ?? $akuns->count());
    $totalAdmin = (int) ($totalAdmin ?? 0);
    $totalMahasiswa = (int) ($totalMahasiswa ?? 0);
    $totalAktif = (int) ($totalAktif ?? 0);
    $totalBlokir = (int) ($totalBlokir ?? 0);
@endphp

<style>
    /* ====== Halaman Manajemen Akun — semua kelas baru berawalan akunadm- ====== */

    /* ---- Banner aturan berbasis peran (v8.5) ---- */
    .akunadm-banner{display:flex;align-items:flex-start;gap:10px;border:1px solid #a7f3d0;background:#ecfdf5;border-radius:12px;padding:12px 16px;font-size:13px;line-height:1.6;color:#065f46;margin-bottom:20px;}
    .akunadm-banner svg{flex-shrink:0;margin-top:2px;}
    .akunadm-banner b{font-weight:700;}

    /* ---- Kartu statistik berwarna ---- */
    .akunadm-stats{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:20px;}
    @media (min-width:640px){.akunadm-stats{grid-template-columns:repeat(3,1fr);}}
    @media (min-width:1024px){.akunadm-stats{grid-template-columns:repeat(5,1fr);}}
    .akunadm-stat{border:1px solid;border-radius:16px;padding:16px;box-shadow:0 1px 2px rgba(15,23,42,.06);transition:transform .15s ease,box-shadow .15s ease;}
    .akunadm-stat:hover{transform:translateY(-2px);box-shadow:0 6px 16px rgba(15,23,42,.08);}
    .akunadm-stat-top{display:flex;align-items:center;gap:10px;}
    .akunadm-stat-chip{width:36px;height:36px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;box-shadow:0 1px 3px rgba(15,23,42,.15);}
    .akunadm-stat-label{flex:1 1 auto;min-width:0;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#64748b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .akunadm-stat-value{margin:12px 0 0;font-size:30px;font-weight:800;line-height:1;}
    .akunadm-stat-sub{margin:6px 0 0;font-size:11px;color:#94a3b8;}
    .akunadm-stat-total{background:#eff6ff;border-color:#dbeafe;color:#1e3a8a;}
    .akunadm-stat-total .akunadm-stat-chip{background:linear-gradient(135deg,#3b82f6,#1d4ed8);}
    .akunadm-stat-admin{background:#fffbeb;border-color:#fef3c7;color:#78350f;}
    .akunadm-stat-admin .akunadm-stat-chip{background:linear-gradient(135deg,#f59e0b,#ea580c);}
    .akunadm-stat-anggota{background:#f0fdfa;border-color:#ccfbf1;color:#134e4a;}
    .akunadm-stat-anggota .akunadm-stat-chip{background:linear-gradient(135deg,#14b8a6,#0f766e);}
    .akunadm-stat-aktif{background:#ecfdf5;border-color:#d1fae5;color:#064e3b;}
    .akunadm-stat-aktif .akunadm-stat-chip{background:linear-gradient(135deg,#10b981,#047857);}
    .akunadm-stat-blokir{background:#fef2f2;border-color:#fecaca;color:#7f1d1d;}
    .akunadm-stat-blokir .akunadm-stat-chip{background:linear-gradient(135deg,#ef4444,#dc2626);}

    /* ---- Panel: toolbar + jumlah + tabel ---- */
    .akunadm-panel{background:#fff;border:1px solid #e5e7eb;border-radius:16px;box-shadow:0 1px 2px rgba(15,23,42,.06);overflow:hidden;}
    .akunadm-toolbar{display:flex;flex-direction:column;gap:12px;padding:16px 20px;border-bottom:1px solid #f1f5f9;}
    @media (min-width:768px){.akunadm-toolbar{flex-direction:row;align-items:center;}}
    .akunadm-searchform{display:flex;flex-wrap:wrap;align-items:center;gap:8px;width:100%;min-width:0;}
    @media (min-width:768px){.akunadm-searchform{max-width:560px;flex-wrap:nowrap;}}
    .akunadm-searchbox{position:relative;flex:1 1 auto;min-width:0;}
    .akunadm-searchbox svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);pointer-events:none;color:#9ca3af;}
    .akunadm-searchbox input{width:100%;border:1px solid #e5e7eb;background:#f8fafc;border-radius:12px;padding:10px 14px 10px 38px;font-size:14px;color:#1e293b;outline:none;font-family:inherit;transition:border-color .15s ease,box-shadow .15s ease;}
    .akunadm-searchbox input:focus{border-color:#3b82f6;box-shadow:0 0 0 4px rgba(59,130,246,.1);}
    .akunadm-searchbox input::placeholder{color:#9ca3af;}
    .akunadm-btn-tambah{margin-left:0;}
    @media (min-width:768px){.akunadm-btn-tambah{margin-left:auto;flex-shrink:0;}}
    .akunadm-countstrip{padding:10px 20px;background:#f8fafc;border-bottom:1px solid #f1f5f9;font-size:12px;color:#64748b;}
    .akunadm-countstrip b{color:#334155;font-weight:700;}

    /* ---- Tombol ---- */
    .akunadm-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:12px;padding:10px 18px;font-size:14px;font-weight:600;line-height:1.2;font-family:inherit;cursor:pointer;text-decoration:none;border:1px solid transparent;transition:background-color .15s ease,border-color .15s ease,color .15s ease;}
    .akunadm-btn-primer{background:linear-gradient(180deg,#3b82f6,#2563eb);color:#fff;box-shadow:0 4px 10px rgba(37,99,235,.25);}
    .akunadm-btn-primer:hover{background:linear-gradient(180deg,#2563eb,#1d4ed8);}
    .akunadm-btn-outline{background:#fff;border-color:#cbd5e1;color:#475569;}
    .akunadm-btn-outline:hover{background:#f1f5f9;}
    .akunadm-btn-kecil{padding:9px 16px;font-size:13px;}
    .akunadm-btn-red{background:#dc2626;color:#fff;}
    .akunadm-btn-red:hover{background:#b91c1c;}

    /* ---- Tabel ---- */
    .akunadm-tablewrap{overflow-x:auto;}
    .akunadm-table{width:100%;min-width:760px;border-collapse:collapse;text-align:left;font-size:14px;}
    .akunadm-table thead th{padding:12px 16px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#9ca3af;border-bottom:1px solid #f1f5f9;white-space:nowrap;}
    .akunadm-table thead th:first-child,.akunadm-table td:first-child{padding-left:20px;}
    .akunadm-table thead th:last-child,.akunadm-table td:last-child{padding-right:20px;}
    .akunadm-table tbody tr{border-top:1px solid #f1f5f9;transition:background-color .15s ease;}
    .akunadm-table tbody tr:hover{background:#f8fafc;}
    .akunadm-table td{padding:14px 16px;vertical-align:middle;}
    .akunadm-usercell{display:flex;align-items:center;gap:12px;min-width:0;}
    .akunadm-usercell > span:not([class]){font-weight:600;color:#1e293b;}
    .akunadm-email{font-size:13px;color:#64748b;word-break:break-all;}
    .akunadm-th-aksi,.akunadm-td-aksi{text-align:right;white-space:nowrap;}
    .akunadm-kosong{text-align:center;color:#9ca3af;padding:32px 12px;font-size:13px;}

    /* ---- Pil peran, workspace, status ---- */
    .akunadm-role{display:inline-flex;align-items:center;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;line-height:1.4;}
    .akunadm-role-admin{background:#2563eb;color:#fff;box-shadow:0 1px 3px rgba(37,99,235,.25);}
    .akunadm-role-anggota{background:#f1f5f9;color:#475569;}
    .akunadm-wpbox{max-width:230px;border:1px solid #e5e7eb;background:#f8fafc;border-radius:8px;padding:8px 12px;}
    .akunadm-wpbox + .akunadm-wpbox{margin-top:6px;}
    .akunadm-wpbox strong{display:block;font-size:12px;font-weight:600;color:#334155;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .akunadm-wpbox small{display:block;font-size:11px;color:#9ca3af;margin-top:1px;}
    .akunadm-wpkosong{font-size:12px;font-style:italic;color:#cbd5e1;}
    .akunadm-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;line-height:1.4;}
    .akunadm-pill-aktif{background:#ecfdf5;color:#059669;box-shadow:inset 0 0 0 1px #d1fae5;}
    .akunadm-pill-blokir{background:#fef2f2;color:#dc2626;box-shadow:inset 0 0 0 1px #fecaca;}
    .akunadm-alasan{font-size:11px;color:#9ca3af;margin-top:4px;max-width:240px;line-height:1.5;}
    .akunadm-alasan b{color:#64748b;font-weight:600;}

    /* ---- Aksi ---- */
    .akunadm-guard{display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:8px;border:1px solid #e5e7eb;background:#f8fafc;color:#94a3b8;font-size:12px;font-weight:600;line-height:1.4;white-space:nowrap;}
    .akunadm-guard svg{flex-shrink:0;}
    .akunadm-act{display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:8px;font-size:12px;font-weight:600;line-height:1.4;font-family:inherit;cursor:pointer;white-space:nowrap;border:1px solid;transition:background-color .15s ease;}
    .akunadm-act svg{flex-shrink:0;}
    .akunadm-act-blokir{border-color:#fecaca;background:rgba(254,242,242,.5);color:#dc2626;}
    .akunadm-act-blokir:hover{background:#fef2f2;}
    .akunadm-act-buka{border-color:#a7f3d0;background:rgba(236,253,245,.5);color:#059669;}
    .akunadm-act-buka:hover{background:#ecfdf5;}

    /* ---- Modal (anti-overflow) ---- */
    .akunadm-overlay{position:fixed;inset:0;z-index:1000;background:rgba(15,23,42,.55);display:none;}
    .akunadm-overlay.is-aktif{display:flex;align-items:flex-end;justify-content:center;}
    .akunadm-modal{background:#fff;width:100%;max-height:92vh;display:flex;flex-direction:column;overflow:hidden;border-radius:16px 16px 0 0;box-shadow:0 24px 60px rgba(15,23,42,.28);}
    .akunadm-modal-sm{max-width:440px;}
    .akunadm-modal-lg{max-width:560px;}
    @media (min-width:640px){
        .akunadm-overlay.is-aktif{align-items:center;padding:16px;}
        .akunadm-modal{max-height:calc(100vh - 32px);border-radius:16px;}
    }
    .akunadm-formwrap{display:flex;flex-direction:column;flex:1 1 auto;min-height:0;}
    .akunadm-modalhead{flex-shrink:0;display:flex;align-items:center;gap:12px;padding:16px 24px;border-bottom:1px solid #f1f5f9;}
    .akunadm-modalicon{width:40px;height:40px;border-radius:12px;background:#eff6ff;color:#2563eb;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;}
    .akunadm-modalicon-danger{background:#fef2f2;color:#dc2626;}
    .akunadm-modalhead-title{min-width:0;flex:1 1 auto;}
    .akunadm-modalhead h3{margin:0;font-size:15px;font-weight:700;color:#1e293b;}
    .akunadm-modalhead p{margin:2px 0 0;font-size:12px;color:#9ca3af;}
    .akunadm-x{flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:0;background:transparent;color:#9ca3af;cursor:pointer;transition:background-color .15s ease,color .15s ease;}
    .akunadm-x:hover{background:#f1f5f9;color:#475569;}
    .akunadm-modalbody{flex:1 1 auto;min-height:0;overflow-y:auto;padding:20px 24px;-webkit-overflow-scrolling:touch;}
    .akunadm-modalfoot{flex-shrink:0;display:flex;justify-content:flex-end;gap:10px;padding:14px 24px;border-top:1px solid #f1f5f9;background:#fff;}
    .akunadm-modalbody .akunadm-banner{margin-bottom:16px;}

    /* ---- Isi form & modal ---- */
    .akunadm-field{margin-bottom:16px;}
    .akunadm-field:last-child{margin-bottom:0;}
    .akunadm-field label{display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;}
    .akunadm-field label b{color:#ef4444;font-weight:700;}
    .akunadm-field input,.akunadm-field select,.akunadm-field textarea{display:block;width:100%;border:1px solid #cbd5e1;border-radius:12px;padding:12px 16px;font-size:14px;color:#1e293b;background:#fff;font-family:inherit;transition:border-color .15s ease,box-shadow .15s ease;}
    .akunadm-field textarea{resize:vertical;min-height:110px;line-height:1.5;}
    .akunadm-field input:focus,.akunadm-field select:focus,.akunadm-field textarea:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 4px rgba(59,130,246,.1);}
    .akunadm-field input::placeholder,.akunadm-field textarea::placeholder{color:#9ca3af;}
    .akunadm-field textarea[name="alasan"]:focus{border-color:#f87171;box-shadow:0 0 0 3px rgba(239,68,68,.1);}
    .akunadm-hint{display:block;font-size:12px;color:#94a3b8;margin-top:6px;}
    .akunadm-errors{background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:12px 14px;margin-bottom:16px;}
    .akunadm-errors strong{display:block;font-size:13px;color:#b91c1c;margin-bottom:4px;}
    .akunadm-errors ul{margin:0;padding-left:18px;}
    .akunadm-errors li{font-size:13px;color:#b91c1c;}

    .akunadm-selectwrap{position:relative;}
    .akunadm-selectwrap select{appearance:none;-webkit-appearance:none;padding-right:44px;}
    .akunadm-selectwrap > svg{position:absolute;right:16px;top:50%;transform:translateY(-50%);pointer-events:none;color:#94a3b8;}
    .akunadm-pass{position:relative;}
    .akunadm-pass > .akunadm-lock{position:absolute;left:16px;top:50%;transform:translateY(-50%);pointer-events:none;color:#94a3b8;}
    .akunadm-pass input{padding-left:44px;padding-right:48px;}
    .akunadm-eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);width:32px;height:32px;border-radius:8px;border:0;background:transparent;color:#94a3b8;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;transition:background-color .15s ease,color .15s ease;}
    .akunadm-eye:hover{background:#f1f5f9;color:#475569;}

    /* ---- Baris akun pada modal blokir ---- */
    .akunadm-akunrow{display:flex;align-items:center;gap:12px;border:1px solid #e5e7eb;border-radius:12px;padding:10px 12px;margin-bottom:16px;}
    .akunadm-akunfoto{width:40px;height:40px;border-radius:999px;object-fit:cover;flex-shrink:0;box-shadow:0 0 0 1px #e2e8f0;}
    .akunadm-akunawal{width:40px;height:40px;border-radius:999px;background:#f1f5f9;color:#475569;font-weight:700;font-size:15px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;}
    .akunadm-akuninfo{flex:1 1 auto;min-width:0;}
    .akunadm-akuninfo strong{display:block;font-size:14px;color:#1e293b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .akunadm-akuninfo span{display:block;font-size:12.5px;color:#9ca3af;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-top:1px;}
    .akunadm-aktifteks{flex-shrink:0;font-size:12px;font-weight:600;color:#059669;}
</style>

{{-- Kartu statistik berwarna --}}
<div class="akunadm-stats">
    <div class="akunadm-stat akunadm-stat-total">
        <div class="akunadm-stat-top">
            <span class="akunadm-stat-chip"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="akunadm-stat-label">Total Akun</span>
        </div>
        <p class="akunadm-stat-value">{{ $totalSemua }}</p>
        <p class="akunadm-stat-sub">Seluruh peran</p>
    </div>
    <div class="akunadm-stat akunadm-stat-admin">
        <div class="akunadm-stat-top">
            <span class="akunadm-stat-chip"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
            <span class="akunadm-stat-label">Total Admin</span>
        </div>
        <p class="akunadm-stat-value">{{ $totalAdmin }}</p>
        <p class="akunadm-stat-sub">Pengelola sistem</p>
    </div>
    <div class="akunadm-stat akunadm-stat-anggota">
        <div class="akunadm-stat-top">
            <span class="akunadm-stat-chip"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5a16 16 0 0 0 6 0"/></svg></span>
            <span class="akunadm-stat-label">Total Anggota</span>
        </div>
        <p class="akunadm-stat-value">{{ $totalMahasiswa }}</p>
        <p class="akunadm-stat-sub">Mahasiswa & umum</p>
    </div>
    <div class="akunadm-stat akunadm-stat-aktif">
        <div class="akunadm-stat-top">
            <span class="akunadm-stat-chip"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg></span>
            <span class="akunadm-stat-label">Akun Aktif</span>
        </div>
        <p class="akunadm-stat-value">{{ $totalAktif }}</p>
        <p class="akunadm-stat-sub">Bisa masuk</p>
    </div>
    <div class="akunadm-stat akunadm-stat-blokir">
        <div class="akunadm-stat-top">
            <span class="akunadm-stat-chip"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m2 2 20 20"/></svg></span>
            <span class="akunadm-stat-label">Akun Terblokir</span>
        </div>
        <p class="akunadm-stat-value">{{ $totalBlokir }}</p>
        <p class="akunadm-stat-sub">Tidak bisa masuk</p>
    </div>
</div>

{{-- Panel: toolbar + jumlah + tabel --}}
<div class="akunadm-panel">
    <div class="akunadm-toolbar">
        <form class="akunadm-searchform" method="GET" action="{{ route('admin.akun') }}">
            <div class="akunadm-searchbox">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau Gmail…" aria-label="Cari akun">
            </div>
            <button type="submit" class="akunadm-btn akunadm-btn-outline akunadm-btn-kecil">Cari</button>
            @if(trim((string)$q) !== '')
                <a href="{{ route('admin.akun') }}" class="akunadm-btn akunadm-btn-outline akunadm-btn-kecil">Reset</a>
            @endif
        </form>
        <button type="button" id="btnTambahAkun" class="akunadm-btn akunadm-btn-primer akunadm-btn-tambah">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            Tambah Akun
        </button>
    </div>

    <div class="akunadm-countstrip">
        @if(trim((string)$q) !== '')
            <b>{{ $akuns->count() }}</b> dari {{ $totalSemua }} akun cocok dengan pencarian “{{ $q }}”
        @else
            <b>{{ $totalSemua }}</b> akun terdaftar
        @endif
    </div>

    <div class="akunadm-tablewrap">
        <table class="akunadm-table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Gmail</th>
                    <th>Peran Sistem</th>
                    <th>Workspace</th>
                    <th>Status</th>
                    <th class="akunadm-th-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($akuns as $u)
                    @php
                        // Status dibaca sama persis seperti cara controller membacanya
                        // (status_akun, status, dan diblokir_pada) supaya tabel dan
                        // kartu statistik tidak bisa saling bertentangan.
                        $nilaiTerblokir = ['diblokir', 'blokir', 'nonaktif', 'non_aktif', 'terblokir', 'blocked', 'banned', 'suspended', 'tidak aktif', 'tidak_aktif', 'inactive'];
                        $statusAkunTeks = strtolower(trim((string)($u->status_akun ?? '')));
                        $statusTeks     = strtolower(trim((string)($u->status ?? '')));
                        $terblokir = in_array($statusAkunTeks, $nilaiTerblokir, true)
                            || in_array($statusTeks, $nilaiTerblokir, true)
                            || !empty($u->diblokir_pada);

                        // REVISI v8.5 — peran dibaca dari kolom "role" milik AKUN
                        // (bukan dari sesi yang sedang masuk). Semua akun dengan
                        // peran Administrator otomatis dilindungi, termasuk akun
                        // admin tambahan yang dibuat belakangan.
                        $peranTeks  = strtolower(trim((string)($u->role ?? '')));
                        $isAdmin    = in_array($peranTeks, ['admin', 'administrator'], true);
                        $adalahAnda = (int) $u->id_user === (int) auth()->id();
                        $alasanBlokir = $u->alasan_blokir ?? $u->blokir_alasan ?? null;
                    @endphp
                    <tr>
                        <td>
                            <div class="akunadm-usercell">
                                <x-avatar :user="$u" size="sm"/>
                                <span>{{ $u->nama }}</span>
                            </div>
                        </td>
                        <td class="akunadm-email">{{ $u->email }}</td>
                        <td>
                            @if($isAdmin)
                                <span class="akunadm-role akunadm-role-admin">Administrator</span>
                            @else
                                <span class="akunadm-role akunadm-role-anggota">Mahasiswa</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $wpsRaw = $wpMap->get($u->id_user);
                                $wps = collect(is_iterable($wpsRaw) ? $wpsRaw : []);
                            @endphp
                            @if($wps->isNotEmpty())
                                @foreach($wps as $wp)
                                    @php
                                        $peranWp = strtolower(trim((string)($wp->peran ?? $wp->role ?? '')));
                                    @endphp
                                    <div class="akunadm-wpbox">
                                        <strong>{{ $wp->nama ?? $wp->nama_workspace ?? 'Workspace' }}</strong>
                                        <small>{{ $peranWp === 'lead' ? 'Project Manager' : ($peranWp === '' ? 'Anggota' : ucfirst($peranWp)) }}</small>
                                    </div>
                                @endforeach
                            @else
                                <span class="akunadm-wpkosong">Belum ikut workspace</span>
                            @endif
                        </td>
                        <td>
                            @if($terblokir)
                                <span class="akunadm-pill akunadm-pill-blokir">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m2 2 20 20"/></svg>
                                    Terblokir
                                </span>
                                @if(trim((string)($alasanBlokir ?? '')) !== '')
                                    <div class="akunadm-alasan">Alasan: <b>“{{ $alasanBlokir }}”</b></div>
                                @else
                                    <div class="akunadm-alasan">Alasan: <b>tidak tercatat</b></div>
                                @endif
                            @else
                                <span class="akunadm-pill akunadm-pill-aktif">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                    Aktif
                                </span>
                            @endif
                        </td>
                        <td class="akunadm-td-aksi">
                            @if($isAdmin && !$terblokir)
                                {{-- Administrator aktif: tanpa aksi blokir, hanya label pelindung --}}
                                @if($adalahAnda)
                                    <span class="akunadm-guard" title="Anda tidak bisa memblokir akun Anda sendiri">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                                        Akun Anda
                                    </span>
                                @else
                                    <span class="akunadm-guard" title="Akun dengan peran Administrator tidak bisa diblokir">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                                        Administrator
                                    </span>
                                @endif
                            @elseif($terblokir)
                                <form action="{{ route('admin.akun.buka', $u->id_user) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="akunadm-act akunadm-act-buka">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                        Buka Blokir
                                    </button>
                                </form>
                            @else
                                <button type="button" class="akunadm-act akunadm-act-blokir btn-blokir"
                                        data-url="{{ route('admin.akun.blokir', $u->id_user) }}"
                                        data-nama="{{ $u->nama }}"
                                        data-email="{{ $u->email }}"
                                        data-foto="{{ $u->avatar_url ?? '' }}">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m2 2 20 20"/></svg>
                                    Blokir
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="akunadm-kosong">
                            @if(trim((string)$q) !== '')
                                Tidak ada akun yang cocok dengan pencarian “{{ $q }}”.
                            @else
                                Belum ada akun terdaftar.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Akun (anti-overflow) --}}
<div class="akunadm-overlay" id="modalTambahAkun" role="dialog" aria-modal="true" aria-labelledby="akunadmTambahTitle">
    <div class="akunadm-modal akunadm-modal-lg">
        <div class="akunadm-modalhead">
            <span class="akunadm-modalicon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            </span>
            <div class="akunadm-modalhead-title">
                <h3 id="akunadmTambahTitle">Tambah Akun Baru</h3>
                <p>Manajemen Akun — TaskMate</p>
            </div>
            <button type="button" class="akunadm-x" data-modal-close aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form class="akunadm-formwrap" action="{{ route('admin.akun.store') }}" method="POST">
            @csrf
            <div class="akunadm-modalbody">
                @if($errors->any() && old('nama') !== null)
                    <div class="akunadm-errors" role="alert">
                        <strong>Periksa kembali isian berikut:</strong>
                        <ul>
                            @foreach($errors->all() as $pesanError)
                                <li>{{ $pesanError }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="akunadm-banner">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                    <span>Akun yang dibuat dapat langsung masuk ke TaskMate menggunakan email dan kata sandi di bawah.</span>
                </div>

                <div class="akunadm-field">
                    <label for="fNama">Nama Lengkap <b>*</b></label>
                    <input type="text" id="fNama" name="nama" value="{{ old('nama') }}" maxlength="100" required placeholder="Contoh: Rina Maulida">
                </div>

                <div class="akunadm-field">
                    <label for="fEmail">Email <b>*</b></label>
                    <input type="email" id="fEmail" name="email" value="{{ old('email') }}" required placeholder="nama@gmail.com">
                    <small class="akunadm-hint">Alamat ini dipakai untuk login TaskMate.</small>
                </div>

                <div class="akunadm-field">
                    <label for="fRole">Peran Sistem <b>*</b></label>
                    <div class="akunadm-selectwrap">
                        <select id="fRole" name="role" required>
                            <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Anggota — Mahasiswa</option>
                            <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                        </select>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>

                <div class="akunadm-field">
                    <label for="fSandi">Kata Sandi <b>*</b></label>
                    <div class="akunadm-pass">
                        <svg class="akunadm-lock" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="fSandi" name="password" minlength="6" required placeholder="Minimal 6 karakter" autocomplete="new-password">
                        <button type="button" id="btnLihatSandi" class="akunadm-eye" aria-label="Lihat kata sandi">
                            <svg id="ikonMataBuka" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg id="ikonMataTutup" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                        </button>
                    </div>
                    <small class="akunadm-hint">Kata sandi minimal 6 karakter — bagikan lewat kanal yang aman.</small>
                </div>
            </div>
            <div class="akunadm-modalfoot">
                <button type="button" class="akunadm-btn akunadm-btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="akunadm-btn akunadm-btn-primer">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Blokir Akun (gaya polos + foto profil) --}}
<div class="akunadm-overlay" id="modalBlokir" role="dialog" aria-modal="true" aria-labelledby="akunadmBlokirTitle">
    <div class="akunadm-modal akunadm-modal-sm">
        <div class="akunadm-modalhead">
            <span class="akunadm-modalicon akunadm-modalicon-danger">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m2 2 20 20"/></svg>
            </span>
            <div class="akunadm-modalhead-title">
                <h3 id="akunadmBlokirTitle">Blokir akun ini?</h3>
                <p>Akun yang diblokir tidak bisa masuk sampai blokirnya dibuka.</p>
            </div>
            <button type="button" class="akunadm-x" data-modal-close aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formBlokir" class="akunadm-formwrap" action="" method="POST">
            @csrf
            <div class="akunadm-modalbody">
                <div class="akunadm-akunrow">
                    <img id="blokirFoto" src="" alt="" class="akunadm-akunfoto" style="display:none">
                    <span id="blokirAwal" class="akunadm-akunawal">A</span>
                    <div class="akunadm-akuninfo">
                        <strong id="blokirNama">Akun</strong>
                        <span id="blokirEmail">—</span>
                    </div>
                    <span class="akunadm-aktifteks">Aktif</span>
                </div>

                <div class="akunadm-field">
                    <label for="fAlasan">Alasan Blokir</label>
                    <textarea id="fAlasan" name="alasan" rows="4" placeholder="Contoh: Akun terdeteksi melakukan spam pada kolom tugas."></textarea>
                    <small class="akunadm-hint">Alasan ini akan ditampilkan saat akun yang diblokir mencoba masuk, serta pada kolom Status di daftar akun.</small>
                </div>
            </div>
            <div class="akunadm-modalfoot">
                <button type="button" class="akunadm-btn akunadm-btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="akunadm-btn akunadm-btn-red">Ya, Blokir Akun</button>
            </div>
        </form>
    </div>
</div>

<script>
    function siapkanOverlay(id) {
        var overlay = document.getElementById(id);
        if (!overlay) {
            return { buka: function () {}, tutup: function () {} };
        }
        function tutup() {
            overlay.classList.remove('is-aktif');
        }
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) tutup();
        });
        Array.prototype.forEach.call(overlay.querySelectorAll('[data-modal-close]'), function (el) {
            el.addEventListener('click', tutup);
        });
        return {
            buka: function () { overlay.classList.add('is-aktif'); },
            tutup: tutup
        };
    }

    (function () {
        var modalTambah = siapkanOverlay('modalTambahAkun');
        var modalBlokir = siapkanOverlay('modalBlokir');
        var formBlokir = document.getElementById('formBlokir');
        var elNama = document.getElementById('blokirNama');
        var elEmail = document.getElementById('blokirEmail');
        var elAwal = document.getElementById('blokirAwal');
        var elFoto = document.getElementById('blokirFoto');
        var elAlasan = document.getElementById('fAlasan');

        /* Foto gagal dimuat -> kembali ke inisial */
        if (elFoto) {
            elFoto.addEventListener('error', function () {
                elFoto.style.display = 'none';
                if (elAwal) elAwal.style.display = 'inline-flex';
            });
        }

        var btnTambah = document.getElementById('btnTambahAkun');
        if (btnTambah) {
            btnTambah.addEventListener('click', function () {
                modalTambah.buka();
                var fokus = document.getElementById('fNama');
                if (fokus) setTimeout(function () { fokus.focus(); }, 60);
            });
        }

        Array.prototype.forEach.call(document.querySelectorAll('.btn-blokir'), function (btn) {
            btn.addEventListener('click', function () {
                var nama = (btn.getAttribute('data-nama') || 'Akun ini').trim();
                var foto = (btn.getAttribute('data-foto') || '').trim();
                if (formBlokir) formBlokir.action = btn.getAttribute('data-url') || '';
                if (elNama) elNama.textContent = nama;
                if (elEmail) elEmail.textContent = btn.getAttribute('data-email') || '—';
                if (elAwal) elAwal.textContent = (nama.charAt(0) || 'A').toUpperCase();
                if (elFoto) {
                    if (foto !== '') {
                        elFoto.src = foto;
                        elFoto.style.display = 'block';
                        if (elAwal) elAwal.style.display = 'none';
                    } else {
                        elFoto.style.display = 'none';
                        if (elAwal) elAwal.style.display = 'inline-flex';
                    }
                }
                if (elAlasan) elAlasan.value = '';
                modalBlokir.buka();
                if (elAlasan) setTimeout(function () { elAlasan.focus(); }, 60);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                modalTambah.tutup();
                modalBlokir.tutup();
            }
        });

        /* Mata lihat/sembunyikan kata sandi */
        var fSandi = document.getElementById('fSandi');
        var btnEye = document.getElementById('btnLihatSandi');
        var ikonBuka = document.getElementById('ikonMataBuka');
        var ikonTutup = document.getElementById('ikonMataTutup');
        if (fSandi && btnEye) {
            btnEye.addEventListener('click', function () {
                var lihat = fSandi.type === 'password';
                fSandi.type = lihat ? 'text' : 'password';
                if (ikonBuka) ikonBuka.style.display = lihat ? 'none' : 'block';
                if (ikonTutup) ikonTutup.style.display = lihat ? 'block' : 'none';
                btnEye.setAttribute('aria-label', lihat ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');
            });
        }

        @if($errors->any() && old('nama') !== null)
            modalTambah.buka();
        @endif
    })();
</script>
@endsection