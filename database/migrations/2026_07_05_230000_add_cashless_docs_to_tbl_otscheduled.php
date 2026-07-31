<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (! Schema::hasColumn('tbl_otscheduled', 'TpaCompany')) {
                $table->string('TpaCompany', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'PolicyNo')) {
                $table->string('PolicyNo', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'ClainNo')) {
                $table->string('ClainNo', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'CashlessImgTpa')) {
                $table->string('CashlessImgTpa', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'CashlessImgIns')) {
                $table->string('CashlessImgIns', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'CashlessImgPolicy')) {
                $table->string('CashlessImgPolicy', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'CashlessImgClaim')) {
                $table->string('CashlessImgClaim', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            $cols = [
                'TpaCompany',
                'PolicyNo',
                'ClainNo',
                'CashlessImgTpa',
                'CashlessImgIns',
                'CashlessImgPolicy',
                'CashlessImgClaim',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('tbl_otscheduled', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
