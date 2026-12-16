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
        Schema::create('pelatihans', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('fee')->default(0);
            $table->unsignedInteger('quota')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pelatihan_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->foreignId('pelatihan_id')->nullable()->constrained('pelatihans')->nullOnDelete();
            $table->string('training_name');
            $table->string('full_name');
            $table->string('nik', 20);
            $table->string('institution');
            $table->text('address');
            $table->string('phone', 32);
            $table->string('email');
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
        Schema::dropIfExists('pelatihan_registrations');
        Schema::dropIfExists('pelatihans');
    }
};
