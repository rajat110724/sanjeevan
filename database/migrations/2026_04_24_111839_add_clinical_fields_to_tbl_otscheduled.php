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
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_otscheduled', 'OcularExamination')) {
                $table->text('OcularExamination')->nullable();
            }
            if (!Schema::hasColumn('tbl_otscheduled', 'MedicalHistory')) {
                $table->text('MedicalHistory')->nullable();
            }
            if (!Schema::hasColumn('tbl_otscheduled', 'AnesthesiaPlanned')) {
                $table->string('AnesthesiaPlanned', 500)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_otscheduled', 'OcularExamination')) {
                $table->dropColumn('OcularExamination');
            }
            if (Schema::hasColumn('tbl_otscheduled', 'MedicalHistory')) {
                $table->dropColumn('MedicalHistory');
            }
            if (Schema::hasColumn('tbl_otscheduled', 'AnesthesiaPlanned')) {
                $table->dropColumn('AnesthesiaPlanned');
            }
        });
    }
};
