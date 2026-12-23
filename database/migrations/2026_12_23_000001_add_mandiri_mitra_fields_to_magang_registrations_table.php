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
        Schema::table('magang_registrations', function (Blueprint $table) {
            $table->string('category', 32)->default('mandiri')->index()->after('code');
            $table->unsignedInteger('participant_count')->default(1)->after('name');
            $table->text('address')->nullable()->after('institution_origin');
            $table->string('profession', 120)->nullable()->after('address');
            $table->string('phone', 32)->nullable()->after('profession');
            $table->string('gender', 32)->nullable()->after('email');
            $table->date('birth_date')->nullable()->after('gender');
            $table->string('photo_path')->nullable()->after('notes');
            $table->string('institution_letter_path')->nullable()->after('photo_path');
            $table->string('ktp_path')->nullable()->after('institution_letter_path');
            $table->string('str_path')->nullable()->after('ktp_path');
            $table->string('ijazah_path')->nullable()->after('str_path');
            $table->string('payment_proof_path')->nullable()->after('ijazah_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('magang_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'participant_count',
                'address',
                'profession',
                'phone',
                'gender',
                'birth_date',
                'photo_path',
                'institution_letter_path',
                'ktp_path',
                'str_path',
                'ijazah_path',
                'payment_proof_path',
            ]);
        });
    }
};
