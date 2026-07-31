<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_users', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_users', 'DigitalSign')) {
                $table->string('DigitalSign', 255)->nullable()->after('Fees');
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_users', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_users', 'DigitalSign')) {
                $table->dropColumn('DigitalSign');
            }
        });
    }
};
