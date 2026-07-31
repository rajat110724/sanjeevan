<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_user_grid_preferences')) {
            Schema::create('tbl_user_grid_preferences', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('UserId');
                $table->string('GridKey', 100);
                $table->text('ColumnOrder')->nullable();
                $table->text('ColumnWidths')->nullable();
                $table->dateTime('UpdatedAt')->nullable();
                $table->unique(['UserId', 'GridKey'], 'user_grid_key_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_user_grid_preferences');
    }
};
