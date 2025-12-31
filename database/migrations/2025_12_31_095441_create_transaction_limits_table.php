<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaction_limits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('limit_type', ['daily', 'monthly']);
            $table->enum('transaction_type', ['transfer', 'deposit', 'withdrawal', 'payment', 'all']);
            $table->decimal('max_amount', 15, 2);
            $table->decimal('current_usage', 15, 2)->default(0);
            $table->timestamp('reset_at');
            $table->timestamps();

            $table->unique(['user_id', 'limit_type', 'transaction_type']);
            $table->index('reset_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_limits');
    }
};
