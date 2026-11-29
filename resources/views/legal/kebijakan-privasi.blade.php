@extends('layouts.auth')

@section('title', 'Kebijakan Privasi — TaskMate')

@section('content')
<style>
    .legal-wrap {
        min-height: 100vh;
        background: #f8fafc;
        color: #1e293b;
        font-family: inherit;
        display: flex;
        flex-direction: column;
    }

    /* ---- Top Navbar ---- */
    .legal-nav {
        position: sticky;
        top: 0;
        z-index: 40;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid #e2e8f0;
    }
    .legal-nav-inner {
        max-width: 880px;
        margin: 0 auto;
        padding: 14px 20px;
        display: flex;
        align-items: center;
    }
    .legal-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #0f172a;
        font-weight: 800;
        font-size: 18px;
        letter-spacing: -0.02em;
    }
    .legal-brand img {
        width: 34px;
        height: 34px;
        object-fit: contain;
        border-radius: 8px;
    }

    /* ---- Main Container ---- */
    .legal-main {
        flex: 1 1 auto;
        max-width: 880px;
        width: 100%;
        margin: 0 auto;
        padding: 32px 20px 56px;
    }

    /* ---- Hero Header ---- */
    .legal-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        color: #ffffff;
        border-radius: 22px;
        padding: 36px 34px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, .12);
        position: relative;
        overflow: hidden;
    }
    .legal-hero::after {
        content: "";
        position: absolute;
        right: -60px;
        top: -60px;
        width: 240px;
        height: 240px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(96, 165, 250, .28), transparent 70%);
        pointer-events: none;
    }
    .legal-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .2);
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #bfdbfe;
    }
    .legal-hero h1 {
        margin: 14px 0 10px;
        font-size: clamp(24px, 3.2vw, 32px);
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    .legal-hero p {
        margin: 0;
        max-width: 680px;
        font-size: 14.5px;
        line-height: 1.65;
        color: #cbd5e1;
    }
    .legal-meta {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid rgba(255, 255, 255, .14);
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        font-size: 12.5px;
        color: #93c5fd;
    }
    .legal-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* ---- 3 Pilar Ringkasan Privasi ---- */
    .priv-pillars {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
        margin-top: 22px;
    }
    @media (min-width: 768px) {
        .priv-pillars {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    .priv-pillar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 13px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
    }
    .priv-pillar-ico {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: none;
    }
    .priv-pillar h3 {
        margin: 0 0 3px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }
    .priv-pillar p {
        margin: 0;
        font-size: 12.5px;
        line-height: 1.55;
        color: #64748b;
    }

    /* ---- Kartu Artikel ---- */
    .legal-article {
        margin-top: 22px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, .04);
    }
    @media (max-width: 639px) {
        .legal-hero { padding: 26px 22px; }
        .legal-article { padding: 22px 20px; }
    }
    .legal-section {
        padding-bottom: 24px;
        margin-bottom: 24px;
        border-bottom: 1px solid #f1f5f9;
    }
    .legal-section:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }
    .legal-section h2 {
        margin: 0 0 10px;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .legal-section h2 span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12.5px;
        font-weight: 800;
        flex: none;
    }
    .legal-section p {
        margin: 0 0 10px;
        font-size: 14px;
        line-height: 1.75;
        color: #475569;
    }
    .legal-section p:last-child {
        margin-bottom: 0;
    }
    .legal-section ul {
        margin: 8px 0 0;
        padding-left: 20px;
        color: #475569;
        font-size: 14px;
        line-height: 1.75;
    }
    .legal-section li {
        margin-bottom: 6px;
    }
    .legal-callout {
        margin-top: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        font-size: 13.5px;
        line-height: 1.65;
        color: #1e40af;
    }

    /* ---- Footer ---- */
    .legal-footer {
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 20px;
        text-align: center;
        font-size: 12.5px;
        color: #64748b;
    }
</style>

<div class="legal-wrap">
    {{-- Navigasi Atas --}}
    <header class="legal-nav">
        <div class="legal-nav-inner">
            <a href="{{ route('landing') }}" class="legal-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo TaskMate">
                <span>TaskMate</span>
            </a>
        </div>
    </header>

    <main class="legal-main">
        {{-- Header Dokumen --}}
        <section class="legal-hero">
            <span class="legal-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Perlindungan Data Pengguna
            </span>
            <h1>Kebijakan Privasi TaskMate</h1>
            <p>Komitmen kami dalam mengumpulkan, melindungi, dan mengelola data akun serta berkas kolaborasi kelompok Anda secara transparan dan aman.</p>
            <div class="legal-meta">
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Pembaruan terakhir: November 2026
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Enkripsi Kata Sandi &amp; Sesi Aman
                </span>
            </div>
        </section>

        {{-- 3 Pilar Utama Privasi --}}
        <div class="priv-pillars">
            <div class="priv-pillar">
                <span class="priv-pillar-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <div>
                    <h3>Kata Sandi Terenkripsi</h3>
                    <p>Kata sandi disimpan menggunakan algoritma hashing satu arah dan tidak pernah dibaca dalam teks biasa.</p>
                </div>
            </div>
            <div class="priv-pillar">
                <span class="priv-pillar-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                </span>
                <div>
                    <h3>Tanpa Pertukaran ke Pihak Ketiga</h3>
                    <p>Data profil, email, maupun berkas tugas kelompok tidak dipertukarkan atau dibagikan kepada pihak luar di luar kebutuhan operasional layanan.</p>
                </div>
            </div>
            <div class="priv-pillar">
                <span class="priv-pillar-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <div>
                    <h3>Akses Terbatas Workspace</h3>
                    <p>Berkas dan papan Kanban hanya dapat dilihat oleh anggota yang tergabung dalam workspace terkait.</p>
                </div>
            </div>
        </div>

        {{-- Isi Kebijakan Privasi (Pasal 01–07) --}}
        <article class="legal-article">
            <section id="priv-1" class="legal-section">
                <h2><span>01</span> Informasi yang Kami Kumpulkan</h2>
                <p>Kami hanya mengumpulkan data yang benar-benar diperlukan untuk menjalankan fungsi kolaborasi kelompok di TaskMate:</p>
                <ul>
                    <li><strong>Informasi Akun:</strong> Nama lengkap, alamat email, foto profil (jika tersedia), serta kata sandi terenkripsi.</li>
                    <li><strong>Data Aktivitas Workspace:</strong> Daftar tugas Kanban, catatan progres, komentar, dan riwayat unggahan berkas draf kelompok.</li>
                    <li><strong>Informasi Teknis Dasar:</strong> Log sesi masuk untuk menjaga keamanan akun dan mencegah penyalahgunaan akses.</li>
                </ul>
            </section>

            <section id="priv-2" class="legal-section">
                <h2><span>02</span> Autentikasi Menggunakan Akun Google</h2>
                <p>Apabila Anda memilih fitur <strong>Masuk / Daftar dengan Google</strong>, TaskMate hanya meminta izin akses profil dasar berupa <strong>nama lengkap</strong>, <strong>alamat email</strong>, dan <strong>foto profil</strong> untuk membuat atau menghubungkan akun Anda secara otomatis.</p>
                <p>TaskMate tidak pernah meminta akses ke Google Drive pribadi, isi kotak masuk Gmail, maupun kontak pribadi Anda.</p>
            </section>

            <section id="priv-3" class="legal-section">
                <h2><span>03</span> Bagaimana Kami Menggunakan Data Anda</h2>
                <p>Data yang terkumpul digunakan secara eksklusif untuk:</p>
                <ul>
                    <li>Mengidentifikasi anggota di dalam setiap workspace dan pembagian tugas kelompok.</li>
                    <li>Mengirimkan notifikasi internal terkait perubahan status Kanban dan pengingat <em>deadline</em> tugas.</li>
                    <li>Menampilkan pratinjau dokumen PDF dan repository berkas kepada anggota tim yang berwenang.</li>
                </ul>
            </section>

            <section id="priv-4" class="legal-section">
                <h2><span>04</span> Penyimpanan &amp; Keamanan Berkas</h2>
                <p>Seluruh kata sandi pengguna di-<em>hash</em> menggunakan standar keamanan Laravel sebelum disimpan ke basis data. Setiap workspace memiliki isolasi hak akses sehingga pengguna di luar kelompok tidak dapat melihat daftar tugas maupun mengunduh berkas repository Anda.</p>
            </section>

            <section id="priv-5" class="legal-section">
                <h2><span>05</span> Cookie &amp; Fitur "Ingat Saya"</h2>
                <p>TaskMate menggunakan <em>cookie</em> sesi esensial untuk mempertahankan status login Anda saat berpindah halaman serta perlindungan CSRF pada setiap pengiriman formulir. Jika Anda mencentang opsi <strong>"Ingat saya di perangkat ini"</strong> saat masuk, token sesi akan disimpan lebih lama pada peramban tersebut hingga Anda menekan tombol keluar (<em>logout</em>).</p>
            </section>

            <section id="priv-6" class="legal-section">
                <h2><span>06</span> Hak Kendali &amp; Pengelolaan Data Pengguna</h2>
                <p>Anda memiliki kendali penuh atas informasi pribadi Anda di TaskMate:</p>
                <ul>
                    <li>Anda dapat memperbarui informasi profil maupun kata sandi kapan saja melalui pengaturan akun.</li>
                    <li>Anda berhak menghapus berkas yang telah Anda unggah atau keluar dari workspace yang tidak lagi diikuti.</li>
                </ul>
                <div class="legal-callout">
                    <strong>Komitmen Privasi:</strong> Apabila Anda membutuhkan bantuan penghapusan akun secara permanen beserta seluruh data terkait, silakan hubungi administrator TaskMate di lingkungan kampus Anda.
                </div>
            </section>

            <section id="priv-7" class="legal-section">
                <h2><span>07</span> Pembaruan Kebijakan Privasi</h2>
                <p>Kebijakan Privasi ini dapat diperbarui secara berkala untuk menyesuaikan peningkatan keamanan maupun fitur baru pada TaskMate. Setiap perubahan akan langsung berlaku sejak dipublikasikan pada halaman ini.</p>
            </section>
        </article>
    </main>

    <footer class="legal-footer">
        &copy; 2026 taskmate.id
    </footer>
</div>
@endsection