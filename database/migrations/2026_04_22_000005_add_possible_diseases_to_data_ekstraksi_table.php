<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_ekstraksi', function (Blueprint $table) {
            $table->json('possible_diseases')->nullable()->after('disease_name');
        });
    }

    public function down(): void
    {
        Schema::table('data_ekstraksi', function (Blueprint $table) {
            $table->dropColumn('possible_diseases');
        });
    }
};
