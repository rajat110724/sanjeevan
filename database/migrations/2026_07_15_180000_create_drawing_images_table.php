<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('drawing_images')) {
            Schema::create('drawing_images', function (Blueprint $table) {
                $table->id();
                $table->string('module_name', 100)->index();
                $table->unsignedBigInteger('reference_id')->index();
                $table->string('title', 255)->nullable();
                $table->string('image_path', 500)->nullable();
                $table->longText('canvas_json')->nullable();
                $table->unsignedInteger('image_width')->nullable();
                $table->unsignedInteger('image_height')->nullable();
                $table->unsignedInteger('created_by')->default(0);
                $table->unsignedInteger('updated_by')->default(0);
                $table->timestamps();

                $table->index(['module_name', 'reference_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('drawing_images');
    }
};
