<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable(); // null = until an admin removes it
            $table->string('reason')->nullable();     // only admins see it
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->string('last_reminder', 10)->nullable(); // 7d | 1d | ended
            $table->timestamps();

            $table->index(['user_id', 'revoked_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_grants');
    }
};
