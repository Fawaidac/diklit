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
        Schema::create('penelitian_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('phone', 32);
            $table->string('institution_origin');
            $table->string('institution_type', 64);
            $table->string('research_type', 32);
            $table->string('profession', 64);
            $table->string('education_level', 64)->nullable();
            $table->text('research_title');
            $table->string('data_collection', 64);
            $table->unsignedTinyInteger('satisfaction_score')->default(3);
            $table->string('social_proof_path')->nullable();
            $table->string('payment_proof_path')->nullable();
            $table->unsignedBigInteger('payment_amount')->default(0);
            $table->json('extra_answers')->nullable();
            $table->string('status', 32)->default('Menunggu')->index();
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penelitian_registrations');
    }
};
