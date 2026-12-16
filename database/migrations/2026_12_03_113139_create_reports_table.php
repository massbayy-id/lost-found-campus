
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories')
                  ->nullOnDelete();

            $table->enum('report_type', ['hilang', 'ditemukan']);
            $table->string('item_name');
            $table->text('description');
            $table->string('location');
            $table->date('event_date');
            $table->string('photo_path')->nullable();
            $table->string('contact_name');
            $table->string('contact_info');

            $table->enum('status', [
                'menunggu_penyerahan',
                'diterima_sekuriti',
                'dipublikasikan',
                'menunggu_pengambilan',
                'sudah_diambil',
                'ditolak'
            ])->default('menunggu_penyerahan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
