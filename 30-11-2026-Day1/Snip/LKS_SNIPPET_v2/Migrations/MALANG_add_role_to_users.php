// OPSI 1 (paling cepat & aman): jalankan SQL ini di phpMyAdmin / mysql
//
//   ALTER TABLE users ADD COLUMN role VARCHAR(5) NOT NULL DEFAULT 'user' AFTER password;
//   UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
//
// OPSI 2: migration  ->  php artisan make:migration add_role_to_users_table --table=users
//         lalu jalankan HANYA file ini (JANGAN `php artisan migrate` biasa, lihat Panduan):
//         php artisan migrate --path=database/migrations/NAMA_FILE_INI.php
// use: lihat Use-Namespace/MALANG_use.php [Migration]

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 5)->default('user')->after('password');
        });

        DB::table('users')->where('email', 'admin@example.com')->update(['role' => 'admin']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
