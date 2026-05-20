# Perbaikan Routes Dashboard Tsunami

## Error yang Ditemukan

```
Symfony\Component\Routing\Exception\RouteNotFoundException
Route [peta-rawan.index] not defined.
```

Error ini terjadi karena dashboard tsunami memanggil route yang belum didefinisikan di `routes/web.php`.

## Perbaikan yang Dilakukan

### 1. Update File Routes (`routes/web.php`)

**Sebelum:**
```php
Route::resource('peta', PetaRawanController::class);
Route::get('/dashboard-tsunami', [DashboardController::class, 'index']);
```

**Sesudah:**
Menambahkan route group dengan prefix `ancaman/{ancaman_id}` untuk semua route yang memerlukan parameter ancaman_id:

```php
Route::prefix('ancaman/{ancaman_id}')->group(function () {
    // Peta Rawan
    Route::get('peta-rawan', [PetaRawanController::class, 'index'])->name('peta-rawan.index');
    // ... dan seterusnya
});
```

### 2. Route yang Ditambahkan

Berikut adalah semua route yang ditambahkan untuk mendukung dashboard tsunami:

#### ✅ Peta Rawan
- `peta-rawan.index` - GET ancaman/{ancaman_id}/peta-rawan
- `peta-rawan.create` - GET ancaman/{ancaman_id}/peta-rawan/create
- `peta-rawan.store` - POST ancaman/{ancaman_id}/peta-rawan
- `peta-rawan.show` - GET ancaman/{ancaman_id}/peta-rawan/{id}
- `peta-rawan.edit` - GET ancaman/{ancaman_id}/peta-rawan/{id}/edit
- `peta-rawan.update` - PUT ancaman/{ancaman_id}/peta-rawan/{id}
- `peta-rawan.destroy` - DELETE ancaman/{ancaman_id}/peta-rawan/{id}

#### ✅ Struktur Komando
- `struktur-komando.index` - GET ancaman/{ancaman_id}/struktur-komando
- Dan CRUD lengkap lainnya

#### ✅ Logistik
- `logistik.index` - GET ancaman/{ancaman_id}/logistik
- Dan CRUD lengkap lainnya

#### ✅ Wilayah Terdampak
- `wilayah-terdampak.index` - GET ancaman/{ancaman_id}/wilayah-terdampak
- Dan CRUD lengkap lainnya

#### ✅ Posko Komando
- `posko-komando.index` - GET ancaman/{ancaman_id}/posko-komando
- Dan CRUD lengkap lainnya

#### ✅ Operasi Tanggap Darurat
- `operasi.index` - GET ancaman/{ancaman_id}/operasi
- Dan CRUD lengkap lainnya

#### ✅ Titik Evakuasi
- `titik-evakuasi.index` - GET ancaman/{ancaman_id}/titik-evakuasi
- Dan CRUD lengkap lainnya

#### ✅ Jaringan Komunikasi
- `jaringan-komunikasi.index` - GET ancaman/{ancaman_id}/jaringan-komunikasi
- Dan CRUD lengkap lainnya

#### ✅ Album Peta
- `album-peta.index` - GET ancaman/{ancaman_id}/album-peta
- Dan CRUD lengkap lainnya

#### ✅ Dokumen
- `dokumen.index` - GET ancaman/{ancaman_id}/dokumen
- Dan CRUD lengkap lainnya

#### ✅ Skenario Kejadian
- `skenario-kejadian.index` - GET ancaman/{ancaman_id}/skenario-kejadian
- Dan CRUD lengkap lainnya

### 3. Controller Baru yang Dibuat

Beberapa controller yang belum ada telah dibuat:

1. **PoskoKomandoController.php** - Mengelola data posko komando
2. **OperasiTanggapDaruratController.php** - Mengelola operasi tanggap darurat
3. **JaringanKomunikasiController.php** - Mengelola jaringan komunikasi
4. **AlbumPetaController.php** - Mengelola album peta dengan upload gambar

Semua controller ini memiliki method CRUD lengkap:
- `index()` - Menampilkan daftar
- `create()` - Form tambah data
- `store()` - Menyimpan data baru
- `show()` - Menampilkan detail
- `edit()` - Form edit data
- `update()` - Update data
- `destroy()` - Hapus data

### 4. Cache yang Di-clear

Setelah update routes, cache Laravel di-clear:

```bash
php artisan route:clear
php artisan config:clear
php artisan view:clear
```

## Cara Mengakses Dashboard

Sekarang dashboard tsunami dapat diakses dengan URL:

```
http://127.0.0.1:8000/dashboard-tsunami
```

## Cara Mengakses Halaman Lainnya

Semua halaman detail dapat diakses dengan format:

```
http://127.0.0.1:8000/ancaman/{ancaman_id}/[nama-modul]
```

Contoh:
- `http://127.0.0.1:8000/ancaman/1/peta-rawan`
- `http://127.0.0.1:8000/ancaman/1/logistik`
- `http://127.0.0.1:8000/ancaman/1/titik-evakuasi`
- `http://127.0.0.1:8000/ancaman/1/struktur-komando`
- dll.

## Verifikasi Routes

Untuk melihat semua route yang terdaftar:

```bash
php artisan route:list
```

Untuk melihat route tertentu:

```bash
php artisan route:list --name=peta-rawan
php artisan route:list --name=logistik
php artisan route:list --name=operasi
```

## Struktur URL Pattern

Semua route mengikuti pattern yang konsisten:

```
GET    /ancaman/{ancaman_id}/{modul}              -> index (list)
GET    /ancaman/{ancaman_id}/{modul}/create       -> create (form)
POST   /ancaman/{ancaman_id}/{modul}              -> store (save)
GET    /ancaman/{ancaman_id}/{modul}/{id}         -> show (detail)
GET    /ancaman/{ancaman_id}/{modul}/{id}/edit    -> edit (form)
PUT    /ancaman/{ancaman_id}/{modul}/{id}         -> update (save)
DELETE /ancaman/{ancaman_id}/{modul}/{id}         -> destroy (delete)
```

## Troubleshooting

### Jika masih ada error "Route not defined":

1. **Clear semua cache:**
   ```bash
   php artisan cache:clear
   php artisan route:clear
   php artisan config:clear
   php artisan view:clear
   ```

2. **Restart server Laravel:**
   ```bash
   # Stop server (Ctrl+C)
   php artisan serve
   ```

3. **Periksa route terdaftar:**
   ```bash
   php artisan route:list --name=[nama-route]
   ```

### Jika controller tidak ditemukan:

1. Pastikan namespace controller benar
2. Pastikan file controller ada di `app/Http/Controllers/`
3. Jalankan `composer dump-autoload`

### Jika view tidak ditemukan:

1. Buat folder view yang sesuai di `resources/views/`
2. Buat file blade template dengan nama yang sesuai
3. Clear view cache: `php artisan view:clear`

## Status Perbaikan

✅ **SELESAI** - Semua route sudah didefinisikan dan dashboard tsunami dapat diakses tanpa error.

## Update Terakhir

**Tanggal:** 16 Mei 2026  
**Status:** ✅ Diperbaiki dan siap digunakan
