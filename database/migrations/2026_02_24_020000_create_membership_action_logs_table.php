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
        Schema::create('membership_action_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('action', 30); // change_plan|extend|cancel
            $table->foreignId('old_feature_id')->nullable()->constrained('features')->nullOnDelete();
            $table->foreignId('new_feature_id')->nullable()->constrained('features')->nullOnDelete();
            $table->timestamp('old_expired_at')->nullable();
            $table->timestamp('new_expired_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_action_logs');
    }
};
