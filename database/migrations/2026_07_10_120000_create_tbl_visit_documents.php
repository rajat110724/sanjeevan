<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_visit_documents')) {
            Schema::create('tbl_visit_documents', function (Blueprint $table) {
                $table->increments('id');
                $table->string('MrdNo', 50)->nullable();
                $table->integer('VisitNo')->nullable();
                $table->date('VisitDate')->nullable();
                $table->string('OriginalName', 255)->nullable();
                $table->string('StoredName', 255)->nullable();
                $table->string('FileType', 50)->nullable();
                $table->integer('FileSize')->default(0);
                $table->text('Remarks')->nullable();
                $table->integer('CreatedBy')->default(0);
                $table->dateTime('CreatedDateTime')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_visit_documents');
    }
};
