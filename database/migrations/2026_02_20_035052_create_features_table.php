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
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Free, Silver, Gold, Diamond
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('duration_days')->nullable();
            $table->integer('interest_limit')->nullable();
            $table->integer('message_limit')->nullable();
            $table->boolean('contact_view')->default(false);
            $table->boolean('priority_listing')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
