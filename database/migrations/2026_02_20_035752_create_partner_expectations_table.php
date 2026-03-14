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
        Schema::create('partner_expectations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->text('general_requirement')->nullable();

            $table->string('country')->nullable()->index();
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->string('min_height')->nullable();
            $table->string('max_height')->nullable();
            $table->string('max_weight')->nullable();

            $table->string('marital_status')->nullable();
            $table->string('religion')->nullable()->index();
            $table->string('complexion')->nullable();
            $table->string('smoking_habit')->nullable();
            $table->string('drinking_habit')->nullable();
            $table->string('min_degree')->nullable();
            $table->string('profession')->nullable()->index();
            $table->json('languages')->nullable();
            $table->string('personality')->nullable();
            $table->string('financial_condition')->nullable();
            $table->string('family_position')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_expectations');
    }
};
