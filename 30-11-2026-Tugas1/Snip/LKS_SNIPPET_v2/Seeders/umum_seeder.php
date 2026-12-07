// php artisan make:seeder UserSeeder   -- use: lihat 01 [Seeder]

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // urutan panggil = urutan dependensi FK
        $this->call([
            RegionalSeeder::class,
            UserSeeder::class,
        ]);
    }
}

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // cara 1: Eloquent (password otomatis di-hash kalau cast 'hashed')
        User::create([
            'id_card_number' => '3507240101850001',
            'name'           => 'Admin',
            'born_date'      => '1985-01-01',
            'gender'         => 'male',
            'address'        => 'Kantor Dinas',
            'regional_id'    => 1,
            'is_admin'       => 1,
            'role'           => 'validator',
            'password'       => 'password123',
        ]);

        // cara 2: query builder (WAJIB Hash::make manual, timestamps manual)
        DB::table('regionals')->insert([
            ['province' => 'Jawa Timur', 'district' => 'Kabupaten Malang', 'village' => 'Desa Singosari'],
            ['province' => 'Jawa Tengah', 'district' => 'Kabupaten Banyumas', 'village' => 'Desa Sokaraja'],
        ]);

        // cara 3: updateOrCreate (aman dijalankan berulang)
        User::updateOrCreate(
            ['id_card_number' => '1234567890123456'],
            ['name' => 'Budi', 'password' => Hash::make('secret'), 'is_admin' => 0]
        );
    }
}

// php artisan db:seed
// php artisan migrate:fresh --seed
// php artisan db:seed --class=UserSeeder
