<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (! Schema::hasColumn('tbl_otscheduled', 'InsuranceComp')) {
                $table->string('InsuranceComp', 255)->nullable()->after('InsComp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_otscheduled', 'InsuranceComp')) {
                $table->dropColumn('InsuranceComp');
            }
        });
    }
};
