<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbl_opto_send_assign')) {
            Schema::table('tbl_opto_send_assign', function (Blueprint $table) {
                if (!Schema::hasColumn('tbl_opto_send_assign', 'OutStatus')) {
                    $table->tinyInteger('OutStatus')->default(0)->after('AssignDateTime');
                }
                if (!Schema::hasColumn('tbl_opto_send_assign', 'OutDateTime')) {
                    $table->dateTime('OutDateTime')->nullable()->after('OutStatus');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tbl_opto_send_assign')) {
            Schema::table('tbl_opto_send_assign', function (Blueprint $table) {
                if (Schema::hasColumn('tbl_opto_send_assign', 'OutDateTime')) {
                    $table->dropColumn('OutDateTime');
                }
                if (Schema::hasColumn('tbl_opto_send_assign', 'OutStatus')) {
                    $table->dropColumn('OutStatus');
                }
            });
        }
    }
};
