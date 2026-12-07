<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infaq_confirmations', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name', 120);
            $table->unsignedBigInteger('amount');
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('notes')->nullable();
            $table->string('proof_path');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infaq_confirmations');
    }
};
