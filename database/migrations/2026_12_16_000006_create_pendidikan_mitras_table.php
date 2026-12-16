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
        Schema::create('pendidikan_mitras', function (Blueprint $table) {
            $table->id();
            $table->string('institution_name');
            $table->unsignedInteger('student_count')->default(0);
            $table->unsignedInteger('quota')->default(0);
            $table->string('active_period', 32)->nullable();
            $table->unsignedBigInteger('revenue_amount')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendidikan_mitras');
    }
};
