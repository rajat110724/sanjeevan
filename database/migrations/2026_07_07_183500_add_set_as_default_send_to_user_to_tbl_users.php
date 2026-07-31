<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbl_users') && ! Schema::hasColumn('tbl_users', 'SetAsDefaultSendToUser')) {
            Schema::table('tbl_users', function (Blueprint $table) {
                $table->unsignedTinyInteger('SetAsDefaultSendToUser')->nullable()->default(0)->after('ShowInReferredUser');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tbl_users') && Schema::hasColumn('tbl_users', 'SetAsDefaultSendToUser')) {
            Schema::table('tbl_users', function (Blueprint $table) {
                $table->dropColumn('SetAsDefaultSendToUser');
            });
        }
    }
};
