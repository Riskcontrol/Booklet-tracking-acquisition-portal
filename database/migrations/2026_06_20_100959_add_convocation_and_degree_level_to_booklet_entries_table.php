<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booklet_entries', function (Blueprint $table) {
            $table->string('convocation')->nullable()->after('session_year');
            $table->enum('degree_level', ['undergraduate', 'postgraduate', 'both'])->nullable()->after('convocation');
        });
    }

    public function down(): void
    {
        Schema::table('booklet_entries', function (Blueprint $table) {
            $table->dropColumn(['convocation', 'degree_level']);
        });
    }
};