<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booklet_entries', function (Blueprint $table) {
            $table->dropForeign(['provider_id']);
            $table->dropColumn(['provider_id', 'screenshot_front', 'screenshot_last']);
        });
    }

    public function down(): void
    {
        Schema::table('booklet_entries', function (Blueprint $table) {
            $table->foreignId('provider_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('screenshot_front')->nullable();
            $table->string('screenshot_last')->nullable();
        });
    }
};