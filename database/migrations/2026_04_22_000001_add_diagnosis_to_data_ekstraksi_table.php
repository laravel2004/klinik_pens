<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_ekstraksi', function (Blueprint $table) {
            $table->text('diagnosis_text')->nullable()->after('response_text');
            $table->json('drug_recommendations')->nullable()->after('diagnosis_text');
        });
    }

    public function down(): void
    {
        Schema::table('data_ekstraksi', function (Blueprint $table) {
            $table->dropColumn(['diagnosis_text', 'drug_recommendations']);
        });
    }
};
