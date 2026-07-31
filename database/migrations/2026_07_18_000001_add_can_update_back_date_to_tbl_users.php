<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_users', function (Blueprint $table) {
            if (! Schema::hasColumn('tbl_users', 'CanUpdateBackDate')) {
                $table->unsignedTinyInteger('CanUpdateBackDate')->nullable()->default(0)->after('OtScheduledApproval');
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_users', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_users', 'CanUpdateBackDate')) {
                $table->dropColumn('CanUpdateBackDate');
            }
        });
    }
};
