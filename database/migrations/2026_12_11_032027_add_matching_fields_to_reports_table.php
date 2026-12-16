<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('matched_report_id')
                ->nullable()
                ->constrained('reports')
                ->nullOnDelete();

            $table->timestamp('matched_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['matched_report_id']);
            $table->dropColumn([
                'matched_report_id',
                'matched_at',
            ]);
        });
    }
};
