
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                  ->constrained('reports')
                  ->cascadeOnDelete();

            $table->foreignId('security_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->dateTime('received_at');
            $table->string('storage_location');
            $table->text('receipt_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_receipts');
    }
};
