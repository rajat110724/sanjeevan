<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbl_queue_managements') && !Schema::hasColumn('tbl_queue_managements', 'RefractionTime')) {
            Schema::table('tbl_queue_managements', function (Blueprint $table) {
                $table->dateTime('RefractionTime')->nullable()->after('InTime');
            });
        }
        if (Schema::hasTable('tbl_queue_managements_temp') && !Schema::hasColumn('tbl_queue_managements_temp', 'RefractionTime')) {
            Schema::table('tbl_queue_managements_temp', function (Blueprint $table) {
                $table->dateTime('RefractionTime')->nullable()->after('InTime');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tbl_queue_managements') && Schema::hasColumn('tbl_queue_managements', 'RefractionTime')) {
            Schema::table('tbl_queue_managements', function (Blueprint $table) {
                $table->dropColumn('RefractionTime');
            });
        }
        if (Schema::hasTable('tbl_queue_managements_temp') && Schema::hasColumn('tbl_queue_managements_temp', 'RefractionTime')) {
            Schema::table('tbl_queue_managements_temp', function (Blueprint $table) {
                $table->dropColumn('RefractionTime');
            });
        }
    }
};
