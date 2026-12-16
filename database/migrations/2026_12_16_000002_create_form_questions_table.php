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
        Schema::create('form_questions', function (Blueprint $table) {
            $table->id();
            $table->string('module', 32)->index(); // pelatihan | magang | penelitian
            $table->string('question_key', 64);
            $table->string('label');
            $table->string('type', 32); // freetext | option | file
            $table->string('subtype', 32)->default('text'); // text | textarea | tel | email | number | daterange | select | radio | file
            $table->boolean('is_required')->default(true);
            $table->string('placeholder')->nullable();
            $table->json('options')->nullable();
            $table->string('accept')->nullable();
            $table->unsignedSmallInteger('max_size_mb')->default(2);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['module', 'question_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_questions');
    }
};
