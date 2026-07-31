<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tbl_decriptions', 'GlassRate')) {
            Schema::table('tbl_decriptions', function (Blueprint $table) {
                $table->decimal('GlassRate', 12, 2)->nullable()->after('Description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tbl_decriptions', 'GlassRate')) {
            Schema::table('tbl_decriptions', function (Blueprint $table) {
                $table->dropColumn('GlassRate');
            });
        }
    }
};
