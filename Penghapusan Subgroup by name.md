# Penghapusan Subgroup by Name

## Latar Belakang

Sebelumnya, file Controller dan Model dikelompokkan berdasarkan nama anggota tim (`Damai/`, `Rendra/`). Hal ini menyebabkan:
- **Duplikasi file** — model yang merepresentasikan tabel yang sama ada di dua tempat
- **Namespace berantakan** — `App\Models\Damai\MstSiswa` dan `App\Models\Siswa` sama-sama mengarah ke tabel `mst_siswa`
- **Kebingungan** — tidak jelas versi mana yang harus dipakai

Semua file kini di-flatten ke satu level: `app/Http/Controllers/` dan `app/Models/`.

---

## Perubahan Controllers

### Dipindah (namespace diupdate, isi dipertahankan utuh)

| Sebelum | Sesudah |
|---|---|
| `Controllers/Damai/AuthController.php` | `Controllers/AuthController.php` |
| `Controllers/Damai/DashboardController.php` | `Controllers/DashboardController.php` |
| `Controllers/Damai/DataSiswaController.php` | `Controllers/DataSiswaController.php` |
| `Controllers/Damai/DtNilaiController.php` | `Controllers/DtNilaiController.php` |
| `Controllers/Damai/MasterPresensiController.php` | `Controllers/MasterPresensiController.php` |
| `Controllers/Damai/PresensiSiswaController.php` | `Controllers/PresensiSiswaController.php` |
| `Controllers/Damai/RoleAccessController.php` | `Controllers/RoleAccessController.php` |
| `Controllers/Damai/RoleManagementController.php` | `Controllers/RoleManagementController.php` |
| `Controllers/Damai/TrRaporController.php` | `Controllers/TrRaporController.php` |
| `Controllers/Rendra/ProgramKeahlianController.php` | `Controllers/ProgramKeahlianController.php` |
| `Controllers/Rendra/KonsentrasiKeahlianController.php` | `Controllers/KonsentrasiKeahlianController.php` |

### Dihapus (sudah tidak relevan)

| File | Alasan |
|---|---|
| `Controllers/AuthController.php` (root lama) | Menggunakan `App\Models\User` bawaan Laravel, sudah digantikan oleh `Damai/AuthController` yang pakai `Karyawan` & `MstSiswa` |

### Tidak diubah (sudah di root)

- `Controllers/ControllerPKL.php`
- `Controllers/KurikulumController.php`
- `Controllers/TPController.php`

---

## Perubahan Models

### Dipindah (namespace diupdate, isi dipertahankan utuh)

| Sebelum | Sesudah |
|---|---|
| `Models/Damai/DtNilai.php` | `Models/DtNilai.php` |
| `Models/Damai/GuruMapel.php` | `Models/GuruMapel.php` |
| `Models/Damai/MstCapaianPembelajaran.php` | `Models/MstCapaianPembelajaran.php` |
| `Models/Damai/MstKelas.php` | `Models/MstKelas.php` |
| `Models/Damai/MstKriteriaKetuntasan.php` | `Models/MstKriteriaKetuntasan.php` |
| `Models/Damai/MstKurikulum.php` | `Models/MstKurikulum.php` |
| `Models/Damai/MstMapel.php` | `Models/MstMapel.php` |
| `Models/Damai/MstSiswa.php` | `Models/MstSiswa.php` |
| `Models/Damai/MstTujuanPembelajaran.php` | `Models/MstTujuanPembelajaran.php` |
| `Models/Damai/PresensiSiswa.php` | `Models/PresensiSiswa.php` |
| `Models/Damai/SiswaKelas.php` | `Models/SiswaKelas.php` |
| `Models/Damai/TrJadwal.php` | `Models/TrJadwal.php` |
| `Models/Damai/TrRapor.php` | `Models/TrRapor.php` |
| `Models/Rendra/KonsentrasiKeahlian.php` | `Models/KonsentrasiKeahlian.php` |
| `Models/Rendra/ProgramKeahlian.php` | `Models/ProgramKeahlian.php` |

### Dihapus (duplikat — digantikan oleh versi Damai yang lebih lengkap)

| File dihapus | Digantikan oleh | Tabel DB |
|---|---|---|
| `Models/Guru.php` | `Models/GuruMapel.php` | `guru_mapel` |
| `Models/GuruMapel.php` (root) | `Models/GuruMapel.php` (dari Damai) | `guru_mapel` |
| `Models/Kelas.php` | `Models/MstKelas.php` | `mst_kelas` |
| `Models/Mapel.php` | `Models/MstMapel.php` | `mst_mapel` |
| `Models/SiswaKelas.php` (root) | `Models/SiswaKelas.php` (dari Damai) | `siswa_kelas` |
| `Models/Siswa.php` | `Models/MstSiswa.php` | `mst_siswa` |
| `Models/jadwal.php` | `Models/TrJadwal.php` | `tr_jadwal` |

### Relasi/method yang di-merge dari model lama ke model baru

Relasi dan method dari model yang dihapus **tidak dibuang**, melainkan dipindahkan ke model penggantinya:

| Model baru | Method yang ditambahkan | Sumber |
|---|---|---|
| `MstKelas` | `siswa()` — belongsToMany `MstSiswa` | `Kelas.php` |
| `MstSiswa` | `kelas()` — belongsToMany `MstKelas` | `Siswa.php` |
| `GuruMapel` | `mapel()`, `jadwal()` | `Guru.php` + `GuruMapel.php` (root) |
| `TrJadwal` | `guru()`, `getByGuru()`, `getByKelas()` | `jadwal.php` |

---

## Perubahan Lain

### `app/Services/JadwalService.php`
Import model lama diganti ke model baru:
- `App\Models\Jadwal` → `App\Models\TrJadwal`
- `App\Models\Guru` → `App\Models\GuruMapel`
- `App\Models\Mapel` → `App\Models\MstMapel`

### `routes/api.php`
Semua import `use App\Http\Controllers\Damai\...` dan `use App\Http\Controllers\Rendra\...` diupdate ke `use App\Http\Controllers\...`.

### `routes/web.php`
Route `POST /register` yang mengarah ke `AuthController` lama (berbasis `App\Models\User`) dihapus karena sudah tidak relevan. Register karyawan dan siswa sudah tersedia di `api.php`.

---

## Struktur Akhir

```
app/
├── Http/
│   └── Controllers/        ← semua controller flat di sini, tidak ada subfolder by nama
│       ├── AuthController.php
│       ├── ControllerPKL.php
│       ├── DashboardController.php
│       ├── DataSiswaController.php
│       ├── DtNilaiController.php
│       ├── KonsentrasiKeahlianController.php
│       ├── KurikulumController.php
│       ├── MasterPresensiController.php
│       ├── PresensiSiswaController.php
│       ├── ProgramKeahlianController.php
│       ├── RoleAccessController.php
│       ├── RoleManagementController.php
│       ├── TPController.php
│       └── TrRaporController.php
└── Models/                 ← semua model flat di sini, tidak ada subfolder by nama
    ├── AccessLog.php
    ├── ActivityLog.php
    ├── DtNilai.php
    ├── GuruMapel.php
    ├── Karyawan.php
    ├── KonsentrasiKeahlian.php
    ├── MitraPkl.php
    ├── MstCapaianPembelajaran.php
    ├── MstKelas.php
    ├── MstKriteriaKetuntasan.php
    ├── MstKurikulum.php
    ├── MstMapel.php
    ├── MstSiswa.php
    ├── MstTujuanPembelajaran.php
    ├── PendaftaranPKL.php
    ├── PklSiswa.php
    ├── PresensiSiswa.php
    ├── ProgramKeahlian.php
    ├── RoleChangeLog.php
    ├── SiswaKelas.php
    ├── TrJadwal.php
    ├── TrRapor.php
    ├── User.php
    └── UserRole.php
```
