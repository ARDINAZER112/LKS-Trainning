// php artisan make:migration create_xxx_table   -- use: lihat 01 [Migration]

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regional_id')->constrained('regionals')->cascadeOnDelete();
            $table->foreignId('job_category_id')->constrained('job_categories');
            $table->string('kopdes_name');
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->integer('capacity')->default(0);
            $table->enum('status', ['PENDING', 'ACCEPTED', 'DECLINED'])->default('PENDING');
            $table->boolean('is_active')->default(true);
            $table->date('born_date')->nullable();
            $table->dateTime('last_audited_at')->nullable();
            $table->string('id_card_number', 16)->unique();
            $table->timestamps();                       // created_at, updated_at
        });

        // tabel pivot
        Schema::create('vacancy_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vacancy_id')->constrained('job_vacancies')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->unique(['vacancy_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancy_tag');
        Schema::dropIfExists('job_vacancies');
    }
};

// ---- tambah kolom ke tabel yang sudah ada:
// Schema::table('users', function (Blueprint $table) {
//     $table->string('role')->default('citizen')->after('is_admin');
// });
//
// URUTAN: tabel induk dulu (regionals) baru tabel anak (job_vacancies),
// kalau terbalik FK error.
