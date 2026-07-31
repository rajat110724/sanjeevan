<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_optometrist', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_optometrist', 'AutorefId')) {
                $table->unsignedBigInteger('AutorefId')->nullable()->after('RefDiffLe');
            }
            if (!Schema::hasColumn('tbl_optometrist', 'AutorefSphRe')) {
                $table->string('AutorefSphRe', 100)->nullable()->after('AutorefId');
            }
            if (!Schema::hasColumn('tbl_optometrist', 'AutorefCylRe')) {
                $table->string('AutorefCylRe', 100)->nullable()->after('AutorefSphRe');
            }
            if (!Schema::hasColumn('tbl_optometrist', 'AutorefAxisRe')) {
                $table->string('AutorefAxisRe', 100)->nullable()->after('AutorefCylRe');
            }
            if (!Schema::hasColumn('tbl_optometrist', 'AutorefSphLe')) {
                $table->string('AutorefSphLe', 100)->nullable()->after('AutorefAxisRe');
            }
            if (!Schema::hasColumn('tbl_optometrist', 'AutorefCylLe')) {
                $table->string('AutorefCylLe', 100)->nullable()->after('AutorefSphLe');
            }
            if (!Schema::hasColumn('tbl_optometrist', 'AutorefAxisLe')) {
                $table->string('AutorefAxisLe', 100)->nullable()->after('AutorefCylLe');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbl_optometrist', function (Blueprint $table) {
            $columns = [
                'AutorefId',
                'AutorefSphRe',
                'AutorefCylRe',
                'AutorefAxisRe',
                'AutorefSphLe',
                'AutorefCylLe',
                'AutorefAxisLe',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('tbl_optometrist', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
