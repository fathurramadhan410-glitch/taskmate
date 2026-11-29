@extends('layouts.auth')

@section('title', 'Ketentuan Layanan — TaskMate')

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

    /* ---- Kartu Artikel ---- */
    .legal-article {
        margin-top: 24px;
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
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Dokumen Legal Platform
            </span>
            <h1>Ketentuan Layanan TaskMate</h1>
            <p>Aturan dan pedoman penggunaan platform kolaborasi tugas kelompok TaskMate untuk pelajar SMP, SMA/SMK, hingga mahasiswa perguruan tinggi.</p>
            <div class="legal-meta">
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Pembaruan terakhir: November 2026
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Berlaku untuk seluruh akun TaskMate
                </span>
            </div>
        </section>

        {{-- Isi Ketentuan Layanan (Pasal 01–08) --}}
        <article class="legal-article">
            <section id="pasal-1" class="legal-section">
                <h2><span>01</span> Penerimaan Ketentuan</h2>
                <p>Dengan mendaftar, masuk, atau menggunakan layanan <strong>TaskMate</strong> (baik melalui pendaftaran email maupun autentikasi akun Google), Anda menyatakan telah membaca, memahami, dan menyetujui seluruh isi Ketentuan Layanan ini.</p>
                <p>Apabila Anda menggunakan TaskMate atas nama kelompok belajar, organisasi kelas, atau instansi pendidikan, Anda bertanggung jawab memastikan seluruh anggota memahami pedoman penggunaan yang berlaku.</p>
            </section>

            <section id="pasal-2" class="legal-section">
                <h2><span>02</span> Pendaftaran Akun &amp; Keamanan</h2>
                <p>Untuk mengakses fitur workspace, papan Kanban, dan penyimpanan berkas kelompok, pengguna wajib memiliki akun aktif yang terdaftar dengan informasi yang akurat.</p>
                <ul>
                    <li>Anda bertanggung jawab penuh menjaga kerahasiaan kata sandi serta aktivitas yang terjadi di dalam akun Anda.</li>
                    <li>Gunakan kata sandi yang kuat (minimal 8 karakter) dan segera perbarui apabila mencurigai adanya akses tanpa izin.</li>
                    <li>Satu pengguna dapat berperan sebagai <em>Leader</em> di satu workspace sekaligus menjadi <em>Member</em> di workspace lainnya.</li>
                </ul>
            </section>

            <section id="pasal-3" class="legal-section">
                <h2><span>03</span> Penggunaan Workspace &amp; Kolaborasi</h2>
                <p>TaskMate dirancang untuk membantu koordinasi tugas akademik, pembagian <em>jobdesk</em>, pemantauan progres di papan Kanban, pengelolaan draf dokumen, serta pengingat tenggat waktu (<em>deadline</em>).</p>
                <ul>
                    <li><em>Leader</em> workspace berhak mengatur keanggotaan, membagikan tautan atau kode QR undangan, serta meninjau status tugas anggota.</li>
                    <li>Setiap anggota diharapkan memperbarui status tugas dan mengunggah berkas kerja secara tertib demi kelancaran kolaborasi tim.</li>
                </ul>
            </section>

            <section id="pasal-4" class="legal-section">
                <h2><span>04</span> Hak Kekayaan Intelektual &amp; Konten Pengguna</h2>
                <p>Seluruh materi tugas, laporan, kode sumber, presentasi, dan berkas draf yang Anda unggah ke repository workspace tetap sepenuhnya menjadi hak milik Anda dan anggota kelompok Anda.</p>
                <p>TaskMate hanya memproses dan menyimpan berkas tersebut untuk keperluan tampilan, pratinjau dokumen, serta distribusi internal kepada anggota dalam workspace yang bersangkutan.</p>
            </section>

            <section id="pasal-5" class="legal-section">
                <h2><span>05</span> Larangan Penggunaan</h2>
                <p>Pengguna dilarang memanfaatkan TaskMate untuk aktivitas yang melanggar hukum maupun norma akademik, antara lain:</p>
                <ul>
                    <li>Mengunggah berkas berbahaya (<em>malware</em>, skrip perusak) atau materi yang melanggar hak cipta pihak lain.</li>
                    <li>Melakukan <em>spam</em>, perundungan digital, atau menyebarkan konten yang mengandung ujaran kebencian maupun pornografi.</li>
                    <li>Mencoba menembus keamanan sistem, memanipulasi hak akses workspace orang lain, atau mengganggu stabilitas server.</li>
                </ul>
            </section>

            <section id="pasal-6" class="legal-section">
                <h2><span>06</span> Integrasi Aplikasi Akademik &amp; Layanan Pihak Ketiga</h2>
                <p>TaskMate menyediakan direktori tautan menuju aplikasi akademik resmi kampus (seperti portal SIAKAD dan E-Learning) serta fitur masuk menggunakan Google OAuth.</p>
                <div class="legal-callout">
                    <strong>Catatan:</strong> Aplikasi akademik eksternal yang diakses melalui tautan di dalam TaskMate dikelola secara independen oleh institusi masing-masing dan tunduk pada kebijakan internal pengelola layanan tersebut.
                </div>
            </section>

            <section id="pasal-7" class="legal-section">
                <h2><span>07</span> Ketersediaan &amp; Pemeliharaan Layanan</h2>
                <p>Kami berupaya menjaga layanan TaskMate tetap aktif dan dapat diandalkan setiap saat. Namun, pemeliharaan sistem berkala atau pembaruan fitur dapat menyebabkan gangguan akses sementara yang akan diinformasikan melalui pemberitahuan platform.</p>
            </section>

            <section id="pasal-8" class="legal-section">
                <h2><span>08</span> Perubahan Ketentuan</h2>
                <p>Tim pengembang TaskMate dapat memperbarui Ketentuan Layanan ini sewaktu-waktu seiring pengembangan fitur baru. Tanggal pembaruan terbaru akan selalu dicantumkan di bagian atas halaman ini.</p>
            </section>
        </article>
    </main>

    <footer class="legal-footer">
        &copy; 2026 taskmate.id
    </footer>
</div>
@endsection