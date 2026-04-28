# MOU Dashboard

Sistem manajemen dokumen MOU (Memorandum of Understanding) berbasis web. Dibangun dengan Laravel 11 + MySQL.

## Fitur

- **Manajemen MOU** — Tambah, edit, hapus dokumen MOU lengkap dengan upload PDF
- **Countdown masa berlaku** — Hitung mundur sisa hari, dengan peringatan otomatis
- **Notifikasi expiry** — Kuning (< 6 bulan), merah bersinar (< 3 bulan), badge di bell icon
- **Auto-expired** — Status MOU otomatis berubah jadi `Expired` lewat scheduler harian
- **View PDF inline** — Preview dokumen langsung via popup modal tanpa download
- **Manajemen Kategori** — Organisir MOU berdasarkan kategori
- **Role-based access** — Administrator (full access) & User (view + download only)
- **Manajemen User** — Admin bisa tambah, edit, hapus akun langsung dari dashboard
- **Login fleksibel** — Bisa masuk pakai email atau username
- **Profil user** — Ganti nama, username, email, dan password

## Requirement

- PHP >= 8.2
- Composer
- MySQL
- Laravel 11

## Instalasi

```bash
git clone https://github.com/username/mou.git
cd mou
install.bat
```

Ikuti prompt, isi konfigurasi database, dan selesai.

> Butuh: PHP di PATH, Composer, dan MySQL berjalan (Laragon/XAMPP).

## Akun Default

| Username | Password | Role |
|---|---|---|
| `admin` | `admin123` | Administrator |
| `afif` | `12345` | User |

## Akses Level

| Fitur | Administrator | User |
|---|---|---|
| Lihat & Download MOU | ✅ | ✅ |
| Tambah / Edit / Hapus MOU | ✅ | ❌ |
| Manajemen Kategori | ✅ | ❌ |
| Manajemen User | ✅ | ❌ |
| Edit profil sendiri | ✅ | ✅ |

## Scheduler (opsional)

Untuk auto-update status expired, tambahkan cron job:

```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

---

by **Afif Syaifullah**
