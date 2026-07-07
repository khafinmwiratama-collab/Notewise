Notewise — Petunjuk menjalankan lokal

Langkah singkat untuk menjalankan aplikasi Laravel ini secara lokal (Windows + XAMPP):

1. Pastikan `php`, `composer` terpasang dan `mysql` berjalan (XAMPP).
2. Salin `.env.example` menjadi `.env` dan atur koneksi database MySQL.

Contoh .env (sesuaikan):
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=notewise
DB_USERNAME=root
DB_PASSWORD=

3. Install dependencies (jika perlu):

```bash
composer install
npm install
npm run build
```

4. Jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
```

5. Jalankan aplikasi (built-in server atau via Apache):

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Lalu buka http://127.0.0.1:8000

6. Scheduler (untuk reminders):

- Pengembangan: jalankan worker scheduler yang memproses jadwal perintah:

```bash
php artisan schedule:work
```

- Produksi: tambahkan cron/Task Scheduler yang menjalankan `php artisan schedule:run` setiap menit.

7. Akun contoh:

- Email: test@example.com
- Password: password

Catatan:

- Pengiriman email: saat ini `SendTaskReminders` membuat `Reminder` dan mengirim email menggunakan `App\\Mail\\TaskReminderMail`. Anda perlu mengatur `MAIL_` variabel pada `.env` (SMTP) agar email benar-benar terkirim. Untuk pengembangan, gunakan `MAIL_MAILER=log` atau `MAIL_MAILER=smtp` dengan mailtrap.
- File terkait: `routes/web.php`, `app/Http/Controllers/*`, `app/Console/Commands/SendTaskReminders.php`, `app/Mail/TaskReminderMail.php`, `database/migrations/*`, `database/seeders/DatabaseSeeder.php`.

Langkah test:

```bash
php artisan test
```

Opsional — autentikasi:

Untuk memisahkan data per user saya dapat menambahkan Laravel Breeze atau Jetstream. Beritahu saya jika mau saya tambahkan.
