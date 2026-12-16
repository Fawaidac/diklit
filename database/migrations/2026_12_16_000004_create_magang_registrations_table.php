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
        Schema::create('magang_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('institution_origin');
            $table->string('target_location');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('duration', 64);
            $table->unsignedBigInteger('fee')->default(0);
            $table->text('notes')->nullable();
            $table->json('extra_answers')->nullable();
            $table->string('status', 32)->default('Menunggu')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('magang_registrations');
    }
};
