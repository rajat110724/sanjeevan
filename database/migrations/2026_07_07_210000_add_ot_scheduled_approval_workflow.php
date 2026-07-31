<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            if (! Schema::hasColumn('tbl_otscheduled', 'ApprovalStatus')) {
                $table->unsignedTinyInteger('ApprovalStatus')->default(0)->after('Status');
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'VerifiedBy')) {
                $table->unsignedInteger('VerifiedBy')->nullable()->after('ApprovalStatus');
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'VerifiedDate')) {
                $table->dateTime('VerifiedDate')->nullable()->after('VerifiedBy');
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'ApprovedBy')) {
                $table->unsignedInteger('ApprovedBy')->nullable()->after('VerifiedDate');
            }
            if (! Schema::hasColumn('tbl_otscheduled', 'ApprovedDate')) {
                $table->dateTime('ApprovedDate')->nullable()->after('ApprovedBy');
            }
        });

        if (Schema::hasColumn('tbl_otscheduled', 'ApprovalStatus')) {
            DB::table('tbl_otscheduled')->update(['ApprovalStatus' => 2]);
        }

        Schema::table('tbl_users', function (Blueprint $table) {
            if (! Schema::hasColumn('tbl_users', 'OtScheduledApproval')) {
                $table->unsignedTinyInteger('OtScheduledApproval')->nullable()->default(0)->after('SetAsDefaultSendToUser');
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_otscheduled', function (Blueprint $table) {
            foreach (['ApprovedDate', 'ApprovedBy', 'VerifiedDate', 'VerifiedBy', 'ApprovalStatus'] as $column) {
                if (Schema::hasColumn('tbl_otscheduled', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('tbl_users', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_users', 'OtScheduledApproval')) {
                $table->dropColumn('OtScheduledApproval');
            }
        });
    }
};
