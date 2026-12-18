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
        Schema::table('pelatihan_registrations', function (Blueprint $table) {
            $table->text('status_note')->nullable()->after('status');
        });

        Schema::table('magang_registrations', function (Blueprint $table) {
            $table->string('email')->nullable()->after('institution_origin');
            $table->text('status_note')->nullable()->after('status');
        });

        Schema::table('penelitian_registrations', function (Blueprint $table) {
            $table->string('email')->nullable()->after('phone');
            $table->text('status_note')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelatihan_registrations', function (Blueprint $table) {
            $table->dropColumn('status_note');
        });

        Schema::table('magang_registrations', function (Blueprint $table) {
            $table->dropColumn(['email', 'status_note']);
        });

        Schema::table('penelitian_registrations', function (Blueprint $table) {
            $table->dropColumn(['email', 'status_note']);
        });
    }
};
