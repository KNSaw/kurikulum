# Bukti Implementasi Proteksi Backend

File ini berisi bagian kode yang bisa di-screenshot untuk dokumentasi keamanan.

## Anti SQL Injection

Laravel Sanctum dipakai untuk autentikasi token, sedangkan proteksi SQL injection utama berasal dari Eloquent ORM dan Query Builder Laravel. Query berikut tidak menggabungkan input user ke string SQL mentah; nilai `$email` dan `$nisn` dikirim sebagai parameter binding oleh Laravel.

```php
private function findActiveKaryawanByEmail(string $email): ?Karyawan
{
    return Karyawan::where('EMAIL_KARYAWAN', $email)
        ->where(function ($query) {
            $query->whereNull('IS_DELETE')
                ->orWhere('IS_DELETE', 0);
        })
        ->first();
}

private function findActiveSiswaByNisn(string $nisn): ?MstSiswa
{
    return MstSiswa::where('NISN_SISWA', $nisn)
        ->where(function ($query) {
            $query->whereNull('IS_DELETE')
                ->orWhere('IS_DELETE', 0);
        })
        ->first();
}
```

Contoh query raw yang tetap aman karena memakai placeholder `?` dan binding array:

```php
->whereRaw('LOWER(NAMA_KURIKULUM) = ?', [mb_strtolower($payload['nama_kurikulum'])])
```

## Anti XSS

Middleware `App\Http\Middleware\XssSanitization` membersihkan input string dari tag HTML/script sebelum request masuk ke controller.

```php
$request->merge($this->sanitize($request->all()));

if (is_string($value)) {
    $input[$key] = trim(strip_tags($value));
}
```

Middleware tersebut sudah terdaftar global di `bootstrap/app.php`.

```php
$middleware->append(XssSanitization::class);
```

## Anti Brute Force

Endpoint login diberi rate limiter khusus. Percobaan login dibatasi 5 kali per menit berdasarkan kombinasi email/NISN dan IP address.

```php
RateLimiter::for('login', function (Request $request) {
    $identifier = strtolower((string) ($request->input('email') ?: $request->input('nisn') ?: 'guest'));

    return Limit::perMinute(5)
        ->by($identifier . '|' . $request->ip())
        ->response(function () {
            return response()->json([
                'message' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.',
            ], 429);
        });
});
```

```php
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
```
