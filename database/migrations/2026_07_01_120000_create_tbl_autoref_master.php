<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_autoref_master')) {
            Schema::create('tbl_autoref_master', function (Blueprint $table) {
                $table->id();
                $table->string('Name', 255);
                $table->unsignedTinyInteger('Status')->default(1);
                $table->unsignedBigInteger('CreatedBy')->nullable();
                $table->unsignedBigInteger('ModifiedBy')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_autoref_master');
    }
};
