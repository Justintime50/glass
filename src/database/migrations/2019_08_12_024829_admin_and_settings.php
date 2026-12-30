<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AdminAndSettings extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('title');
            $table->integer('theme'); # theme selected with an ID
            $table->integer('comments'); # disabled or enabled blog-wide
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('categories', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->integer('user_id');
            $table->string('category');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->text('bio')->nullable();
            $table->integer('profile_pic_id')->nullable();
            $table->integer('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Only up migrations are allowed
    }
}
