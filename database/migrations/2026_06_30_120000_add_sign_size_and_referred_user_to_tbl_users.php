<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_users', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_users', 'DigitalSignWidth')) {
                $table->unsignedSmallInteger('DigitalSignWidth')->nullable()->default(130)->after('DigitalSign');
            }
            if (!Schema::hasColumn('tbl_users', 'DigitalSignHeight')) {
                $table->unsignedSmallInteger('DigitalSignHeight')->nullable()->default(45)->after('DigitalSignWidth');
            }
            if (!Schema::hasColumn('tbl_users', 'ShowInReferredUser')) {
                $table->unsignedTinyInteger('ShowInReferredUser')->nullable()->default(0)->after('DigitalSignHeight');
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_users', function (Blueprint $table) {
            foreach (['ShowInReferredUser', 'DigitalSignHeight', 'DigitalSignWidth'] as $column) {
                if (Schema::hasColumn('tbl_users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
