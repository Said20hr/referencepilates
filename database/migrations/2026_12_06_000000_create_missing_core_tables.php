<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * These tables were created by the old Voyager admin and never had their own
 * migration, so a fresh install could not run the site. Existing databases
 * already have them and are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('display_name');
                $table->timestamps();
            });

            DB::table('roles')->insert([
                ['id' => 1, 'name' => 'admin', 'display_name' => 'Administrateur', 'created_at' => now(), 'updated_at' => now()],
                ['id' => 2, 'name' => 'user', 'display_name' => 'Client', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (! Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('subject')->nullable();
                $table->string('question')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('parent_id')->nullable()->index();
                $table->integer('order')->nullable();
                $table->string('name')->nullable();
                $table->string('slug')->nullable()->unique();
                $table->text('description');
                $table->string('picture');
                $table->tinyInteger('hidden')->default(0);
                $table->tinyInteger('closed')->default(0);
                $table->timestamps();
            });
        }

        $userColumns = [
            'role_id'    => fn (Blueprint $t) => $t->unsignedBigInteger('role_id')->nullable()->index(),
            'avatar'     => fn (Blueprint $t) => $t->string('avatar')->nullable()->default('users/default.png'),
            'settings'   => fn (Blueprint $t) => $t->text('settings')->nullable(),
            'trial_used' => fn (Blueprint $t) => $t->integer('trial_used')->default(0),
        ];

        foreach ($userColumns as $name => $define) {
            if (! Schema::hasColumn('users', $name)) {
                Schema::table('users', fn (Blueprint $table) => $define($table));
            }
        }

        if (! Schema::hasColumn('videos', 'new')) {
            Schema::table('videos', fn (Blueprint $table) => $table->boolean('new')->default(false));
        }
    }

    public function down(): void
    {
        //
    }
};
