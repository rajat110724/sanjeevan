<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbl_otscheduled') && ! Schema::hasColumn('tbl_otscheduled', 'PrintTemplate')) {
            Schema::table('tbl_otscheduled', function (Blueprint $table) {
                $table->string('PrintTemplate', 64)->nullable()->after('PterygiumId');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tbl_otscheduled') && Schema::hasColumn('tbl_otscheduled', 'PrintTemplate')) {
            Schema::table('tbl_otscheduled', function (Blueprint $table) {
                $table->dropColumn('PrintTemplate');
            });
        }
    }
};
