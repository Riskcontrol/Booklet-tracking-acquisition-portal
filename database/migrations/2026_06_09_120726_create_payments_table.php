<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booklet_entry_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('reference_number')->nullable();
            $table->date('payment_date')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};