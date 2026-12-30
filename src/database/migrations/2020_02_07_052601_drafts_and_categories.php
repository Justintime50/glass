<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DraftsAndCategories extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Split so SQLite via test suite can work since it doesn't support multiple actions at once when renaming
        Schema::table('posts', function (Blueprint $table): void {
            $table->renameColumn('category', 'category_id');
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->integer('published');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->softDeletes();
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
