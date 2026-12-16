
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_claims', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                  ->constrained('reports')
                  ->cascadeOnDelete();

            $table->foreignId('security_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('claimant_name');
            $table->text('verification_notes')->nullable();

            $table->dateTime('handed_over_at')->nullable();

            $table->enum('claim_status', [
                'menunggu_verifikasi',
                'disetujui',
                'ditolak',
                'selesai'
            ])->default('menunggu_verifikasi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_claims');
    }
};
