<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Additive only: one active device per member, and a login history for shared-account alerts. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'device_token')) {
                $table->string('device_token', 64)->nullable();
            }
            if (! Schema::hasColumn('users', 'sharing_alerted_at')) {
                $table->timestamp('sharing_alerted_at')->nullable();
            }
        });

        Schema::create('account_logins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('ip', 45)->nullable();
            $table->string('device', 120)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->boolean('replaced_other_device')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_logins');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['device_token', 'sharing_alerted_at']);
        });
    }
};
