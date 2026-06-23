<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_ekstraksi', function (Blueprint $table) {
            $table->foreignId('pasien_id')
                ->nullable()
                ->after('id')
                ->constrained('pasiens')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('data_ekstraksi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pasien_id');
        });
    }
};
