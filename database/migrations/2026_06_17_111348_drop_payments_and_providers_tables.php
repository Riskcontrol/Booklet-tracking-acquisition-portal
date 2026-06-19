<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('providers');
    }

    public function down(): void
    {
        // Tables intentionally not recreated on rollback.
        // Restore from a previous migration backup if needed.
    }
};