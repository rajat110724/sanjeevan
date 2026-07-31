<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("SET SESSION sql_mode = ''");

        Schema::table('tbl_ot_notes', function (Blueprint $table) {
            if (! Schema::hasColumn('tbl_ot_notes', 'TpaCompany')) {
                $table->string('TpaCompany', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_ot_notes', 'InsuranceComp')) {
                $table->string('InsuranceComp', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_ot_notes', 'PolicyNo')) {
                $table->string('PolicyNo', 255)->nullable();
            }
            if (! Schema::hasColumn('tbl_ot_notes', 'ClainNo')) {
                $table->string('ClainNo', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_ot_notes', function (Blueprint $table) {
            foreach (['TpaCompany', 'InsuranceComp', 'PolicyNo', 'ClainNo'] as $col) {
                if (Schema::hasColumn('tbl_ot_notes', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
