<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_ekstraksi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('original_text');
            $table->json('response_text');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_ekstraksi');
    }
};
