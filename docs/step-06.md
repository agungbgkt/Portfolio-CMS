# MEMBUAT ELOQUENT MODEL DAN RELASINYA
Kita Perlu Eloquent Model Sebelum Membuat API karena sebagai berikut:
1. Keamanan Mass Assignment ( $fillable )
   - Mencegah penyerang menyuntikkan kolom sensitif (misal views_count atau id) lewat request API.
2. Casting Otomatis ( casts() )
   - Mengonversi tipe data PostgreSQL secara otomatis.
3. Relasi Antar-Tabel
   - Menghubungkan Project ↔ Technology, SkillCategory → Skill, dan User ↔ Profile agar nanti pengambilan data di API cukup 1 baris (Eager Loading) dan terhindar dari masalah performa N+1 Query.
4. Menghindari Jebakan Penamaan Tabel Laravel
   - Secara bawaan, Laravel menganggap bentuk jamak dari Education adalah education (tanpa huruf s), padahal tabel kita di PostgreSQL bernama educations. Maka kita wajib mendefinisikan protected $table = 'educations'; secara eksplisit.

# Langkah pertama generate menggunakan ( php artisan make:model nama_model )

# Di table User menggunakan HasApiTokens agar Laravel Sanctum bisa menerbitkan Bearer Token saat admin login.

# Di table User menggunakan HasOne untuk mendefinisikan relasi one-to-one (satu ke satu) antara tabel users dan profiles. Artinya 1 user untuk 1 profile.

# HasFactory memungkinkan model menggunakan Factory untuk menghasilkan data secara otomatis. menggunakan php artisan make:factory kemudian menggunakan php artisan tinker dan User::factory()->count(10)->create(); untuk generate 10 akun dummy.

# Di table Profile ada BelongsTo yang berarti Profile ini dimiliki 1 User.

# Di table SkillCategory terdapat HasMany yang artinya 1 User dapat memiliki banyak skill.

# Di table Project terdapat BelongsToMany, yang artinya 1 project dapat memiliki banyak technology, menggunakan 'project_technology' karena itu adalah 'pivot_table' (yang menghubungkan projects dan technologies).

# Di table Project menggunakan 'orderBy' untuk mengurutkan hasil relasi. bisa memakai orderBy('sort_order', 'desc') untuk mengurutkan dari terbesar ke terkecil.

# Di table Project, function pageViews hanya menggunakan 'class' karena Konvensi Laravel, laravel bisa menebak nama tabel dan foreign key sehingga tidak perlu selalu menuliskannya.

# DATABASE SEEDERS & AKTIVASI STORAGE LINK
Dibuat untuk:
1. Satu-satunya Pintu Masuk Admin: 
Karena kita tidak menyediakan halaman registrasi publik demi keamanan. AdminSeeder adalah cara resmi dan aman untuk membuat akun Super Admin pertama kali (baik di lokal maupun nanti saat deployment).
2. Prinsip Idempotent (updateOrCreate / firstOrCreate):
Semua seeder di tulis agar aman dijalankan berkali-kali tanpa memicu error duplicate unique key di PostgreSQL.
3. Kredensial Tidak Di-hardcode:
Email dan password admin dibaca dari server/.env agar password asli untuk production tidak pernah ikut tersimpan di riwayat GitHub.

Langkah 1. Tambahkan Kredensial Admin di Environment (Tambahkan juga placeholdernya ke .env.example)
Langkah 2. Generate File Seeder (AdminSeeder & PortfolioSeeder) AdminSeeder => akun khusus admin, PortfolioSeeder => kategori skill, skill, teknologi, layanan dan proyek (data dummy)

foreach($array as $item) {
    // $array = kumpulan data
    // $item  = satu data dari kumpulan tersebut
}

# Command untuk Seeder
1. php artisan db:seed -> Menjalankan semua seeder yang terdaftar di DatabaseSeeder.php
2. php artisan db:seed --class=Nama_Seeder -> Menjalankan seeder tertentu
3. masuk function run() di DatabaseSeeder.php dan tambahkan di callback call(), tambahkan seperti ini, Nama_Seeder::class
