<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiakadApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Kelola aplikasi SIAKAD & E-Learning (menu Administrator).
 *
 * LANGKAH 42 — SATU TABEL UNTUK SEMUA:
 * Sebelumnya controller ini menulis ke tabel "siakad_applications",
 * padahal model SiakadApp dan halaman semua-role (/siakad) membaca
 * tabel "siakad_apps" (hasil migrasi resmi). Akibatnya deskripsi dan
 * aplikasi yang disimpan admin tidak pernah tampil di halaman pengguna.
 * Kini controller bekerja pada tabel yang sama lewat model SiakadApp.
 */
class SiakadAppController extends Controller
{
    /* =====================================================================
     |  AKSI UTAMA (dipakai routes/web.php)
     * ==================================================================== */

    /**
     * Daftar aplikasi SIAKAD (GET /admin/siakad).
     * Mendukung ?q= (pencarian) dan ?edit= (memuat aplikasi ke form atas).
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $apps = SiakadApp::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('url', 'like', "%{$q}%")
                        ->orWhere('tag', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->orderBy('urutan')
            ->orderBy('nama')
            ->orderBy('id_siakad_app')
            ->get();

        // Mode edit: /admin/siakad?edit=ID mengisi form di atas dengan data aplikasi.
        $editApp = null;
        $idEdit  = (int) $request->query('edit', 0);
        if ($idEdit > 0) {
            $editApp = SiakadApp::find($idEdit);
        }

        return view('admin.siakad', [
            'apps'    => $apps,
            'editApp' => $editApp,
            'q'       => $q,

            // Alias lama dipertahankan agar kompatibel dengan berkas view mana pun.
            'aplikasi'       => $apps,
            'aplikasis'      => $apps,
            'daftarAplikasi' => $apps,
            'daftar'         => $apps,
            'siakad'         => $apps,
            'siakadApps'     => $apps,
            'totalSemua'     => $apps->count(),
            'totalAplikasi'  => $apps->count(),
        ]);
    }

    /** Alias untuk index() bila route memanggil method "daftar". */
    public function daftar()
    {
        return $this->index(request());
    }

    /**
     * Simpan aplikasi baru (POST /admin/siakad → route admin.siakad.store).
     */
    public function store(Request $request)
    {
        $validasi = $this->validasi($request);

        if ($validasi->fails()) {
            return back()
                ->withErrors($validasi)
                ->withInput()
                ->with('gagal', 'Periksa kembali isian form: ' . $validasi->errors()->first());
        }

        $logo = $this->simpanLogo($request);

        try {
            SiakadApp::create([
                'nama'      => trim((string) $request->input('nama')),
                'url'       => trim((string) $request->input('url')),
                'deskripsi' => $this->teksBersih($request->input('deskripsi')),
                'tag'       => $this->teksBersih($request->input('tag')) ?? 'Umum',
                'urutan'    => $request->filled('urutan')
                    ? max(0, (int) $request->input('urutan'))
                    : ((int) SiakadApp::max('urutan') + 1),
                'logo'      => $logo,
                'aktif'     => true, // eksplisit: aplikasi baru langsung tampil di halaman semua-role
            ]);
        } catch (\Throwable $e) {
            // Simpan gagal → hapus logo yang sudah terunggah agar tidak jadi berkas yatim.
            $this->hapusFileLogo($logo);

            return redirect()->route('admin.siakad')
                ->with('gagal', 'Gagal menyimpan aplikasi SIAKAD: ' . $e->getMessage());
        }

        return redirect()->route('admin.siakad')
            ->with('sukses', 'Aplikasi SIAKAD berhasil ditambahkan dan langsung tampil di halaman SIAKAD & E-Learning.');
    }

    /** Alias untuk store() bila route memanggil method "simpan". */
    public function simpan(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Perbarui aplikasi (POST /admin/siakad/{app}/update).
     */
    public function update(Request $request, $app)
    {
        $aplikasi = SiakadApp::find($app);

        if (!$aplikasi) {
            return redirect()->route('admin.siakad')
                ->with('gagal', 'Aplikasi SIAKAD tidak ditemukan.');
        }

        $validasi = $this->validasi($request);

        if ($validasi->fails()) {
            return back()
                ->withErrors($validasi)
                ->withInput()
                ->with('gagal', 'Periksa kembali isian form: ' . $validasi->errors()->first());
        }

        $logoBaru = $this->simpanLogo($request);
        $logoLama = $aplikasi->logo;

        $data = [
            'nama'      => trim((string) $request->input('nama')),
            'url'       => trim((string) $request->input('url')),
            'deskripsi' => $this->teksBersih($request->input('deskripsi')),
            'tag'       => $this->teksBersih($request->input('tag')) ?? 'Umum',
        ];

        // Kalau form tidak mengisi urutan, nilai urutan lama dipertahankan.
        if ($request->filled('urutan')) {
            $data['urutan'] = max(0, (int) $request->input('urutan'));
        }

        if ($logoBaru) {
            $data['logo'] = $logoBaru;
        }

        try {
            $aplikasi->update($data);
        } catch (\Throwable $e) {
            $this->hapusFileLogo($logoBaru);

            return redirect()->route('admin.siakad')
                ->with('gagal', 'Gagal memperbarui aplikasi SIAKAD: ' . $e->getMessage());
        }

        // Update sukses → rapikan berkas logo lama bila diganti.
        if ($logoBaru && !empty($logoLama) && $logoLama !== $logoBaru) {
            $this->hapusFileLogo($logoLama);
        }

        return redirect()->route('admin.siakad')
            ->with('sukses', 'Aplikasi SIAKAD berhasil diperbarui.');
    }

    /** Alias untuk update() bila route memanggil method "perbarui". */
    public function perbarui(Request $request, $app)
    {
        return $this->update($request, $app);
    }

    /**
     * Hapus aplikasi (POST /admin/siakad/{app}/hapus).
     */
    public function destroy($app)
    {
        $aplikasi = SiakadApp::find($app);

        if (!$aplikasi) {
            return redirect()->route('admin.siakad')
                ->with('gagal', 'Aplikasi SIAKAD tidak ditemukan.');
        }

        $logoLama = $aplikasi->logo;

        try {
            $aplikasi->delete();
        } catch (\Throwable $e) {
            return redirect()->route('admin.siakad')
                ->with('gagal', 'Gagal menghapus aplikasi SIAKAD: ' . $e->getMessage());
        }

        // Hapus sukses → rapikan berkas logo milik aplikasi tersebut.
        $this->hapusFileLogo($logoLama);

        return redirect()->route('admin.siakad')
            ->with('sukses', 'Aplikasi SIAKAD berhasil dihapus.');
    }

    /** Alias untuk destroy() bila route memanggil method "hapus". */
    public function hapus($app)
    {
        return $this->destroy($app);
    }

    /* =====================================================================
     |  HELPER INTERNAL
     * ==================================================================== */

    /**
     * Aturan validasi form Tambah/Edit Aplikasi.
     * Batas panjang mengikuti skema tabel siakad_apps (migrasi resmi).
     */
    private function validasi(Request $request)
    {
        return Validator::make($request->all(), [
            'nama'      => ['required', 'string', 'max:100'],
            'url'       => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tag'       => ['nullable', 'string', 'max:50'],
            'urutan'    => ['nullable', 'integer', 'min:0'],
            'logo'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:4096'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang atau terlalu besar.',
            'image'    => 'Logo harus berupa gambar (JPG/PNG/WEBP/GIF/SVG).',
            'mimes'    => 'Format logo harus JPG, PNG, WEBP, GIF, atau SVG.',
            'integer'  => 'Urutan harus berupa angka.',
        ]);
    }

    /** Ubah input teks menjadi NULL bila kosong (tersimpan NULL, bukan ''). */
    private function teksBersih($nilai): ?string
    {
        $teks = trim((string) ($nilai ?? ''));

        return $teks === '' ? null : $teks;
    }

    /**
     * Simpan logo ke public/images/siakad dan kembalikan NAMA BERKAS saja
     * (mis. "1737..._logo_edlink.png") — sesuai konvensi accessor logo_url
     * pada model SiakadApp, sehingga logo tampil benar di halaman semua-role.
     */
    private function simpanLogo(Request $request): ?string
    {
        if (!$request->hasFile('logo') || !$request->file('logo')->isValid()) {
            return null;
        }

        $berkas     = $request->file('logo');
        $namaAsli   = pathinfo($berkas->getClientOriginalName(), PATHINFO_FILENAME);
        $ekstensi   = strtolower($berkas->getClientOriginalExtension() ?: 'png');
        $namaBersih = trim((string) preg_replace('/[^A-Za-z0-9\-_]/', '_', $namaAsli), '_') ?: 'logo';
        $namaBerkas = time() . '_' . $namaBersih . '.' . $ekstensi;

        $folder = public_path('images/siakad');
        if (!is_dir($folder)) {
            @mkdir($folder, 0775, true);
        }

        $berkas->move($folder, $namaBerkas);

        return $namaBerkas;
    }

    /**
     * Hapus berkas logo di public/images/siakad.
     * Hanya nama berkas polos yang disentuh (yang mengandung "/" dilewati)
     * supaya logo bawaan lain tidak ikut terhapus.
     */
    private function hapusFileLogo(?string $namaBerkas): void
    {
        if (empty($namaBerkas) || str_contains($namaBerkas, '/')) {
            return;
        }

        $pathLengkap = public_path('images/siakad/' . $namaBerkas);

        if (is_file($pathLengkap)) {
            @unlink($pathLengkap);
        }
    }
}