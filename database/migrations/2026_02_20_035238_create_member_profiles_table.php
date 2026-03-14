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
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->date('date_of_birth')->nullable()->index();
            $table->string('gender')->nullable()->index();
            $table->string('religion')->nullable()->index();
            $table->string('marital_status')->nullable()->index();
            $table->json('languages')->nullable();

            $table->string('profession')->nullable()->index();
            $table->string('financial_condition')->nullable();
            $table->string('smoking_habit')->nullable();
            $table->string('drinking_habit')->nullable();
            $table->text('about_me')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
    }
};
