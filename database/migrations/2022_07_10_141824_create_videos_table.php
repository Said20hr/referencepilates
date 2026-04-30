<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable();
            $table->string('title');
            $table->string('slug');
            $table->string('vimeo_link');
            $table->text('excerpt')->nullable();
            $table->text('body')->nullable();
            $table->boolean('available')->default(0);
            $table->boolean('lock')->default(0);
            $table->string('duration')->nullable();
            $table->text('image')->default('client/img/episodes/saida.jpg');
            $table->enum('type', ['BEGINNER', 'MEDIUM', 'ADVANCED'])->nullable();
            // SEO
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();;
            $table->text('meta_keywords')->nullable();;

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('videos');
    }
};
