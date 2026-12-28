<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Records whether the reply email actually left, so the admin inbox can show
 * "email envoyé" or the error. Also widens `answer` from 255 characters to
 * text (a longer reply failed with "Data too long", so it was never saved)
 * and lets contact-form messages without a subject be saved. No data lost.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (! Schema::hasColumn('appointments', 'answer_emailed_at')) {
                $table->timestamp('answer_emailed_at')->nullable();
            }
            if (! Schema::hasColumn('appointments', 'answer_email_error')) {
                $table->string('answer_email_error', 500)->nullable();
            }
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->string('subject')->nullable()->change();
            $table->text('answer')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['answer_emailed_at', 'answer_email_error']);
        });
    }
};
