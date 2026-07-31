<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_otscheduled', 'Surgeon')) {
                $table->string('Surgeon', 255)->nullable();
            }
            if (!Schema::hasColumn('tbl_otscheduled', 'Assistant')) {
                $table->string('Assistant', 255)->nullable();
            }
            if (!Schema::hasColumn('tbl_otscheduled', 'Anaethetist')) {
                $table->string('Anaethetist', 255)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_otscheduled', 'Surgeon')) {
                $table->dropColumn('Surgeon');
            }
            if (Schema::hasColumn('tbl_otscheduled', 'Assistant')) {
                $table->dropColumn('Assistant');
            }
            if (Schema::hasColumn('tbl_otscheduled', 'Anaethetist')) {
                $table->dropColumn('Anaethetist');
            }
        });
    }
};
