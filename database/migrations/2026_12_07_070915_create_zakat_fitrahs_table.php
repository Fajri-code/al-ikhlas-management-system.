<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zakat_fitrahs', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('muzakki_name');
            $table->string('phone', 30)->nullable();
            $table->string('address')->nullable();
            $table->unsignedInteger('people_count');
            $table->enum('type', ['beras', 'uang']);
            $table->decimal('rice_kg', 8, 2)->default(0);
            $table->unsignedBigInteger('money_amount')->default(0);
            $table->date('paid_at')->index();
            $table->enum('status', ['terkumpul', 'disalurkan'])->default('terkumpul');
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_fitrahs');
    }
};
