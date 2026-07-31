<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_opto_send_assign')) {
            Schema::create('tbl_opto_send_assign', function (Blueprint $table) {
                $table->increments('id');
                $table->string('MrdNo', 50)->nullable();
                $table->string('PatientName', 255)->nullable();
                $table->string('Age', 20)->nullable();
                $table->string('Gender', 20)->nullable();
                $table->string('Phone', 30)->nullable();
                $table->integer('VisitNo')->nullable();
                $table->date('VisitDate')->nullable();
                $table->integer('OptoId')->nullable();
                $table->string('OptoName', 255)->nullable();
                $table->text('Remark')->nullable();
                $table->dateTime('AssignDateTime')->nullable();
                $table->integer('CreatedBy')->default(0);
                $table->date('CreatedDate')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_opto_send_assign');
    }
};
