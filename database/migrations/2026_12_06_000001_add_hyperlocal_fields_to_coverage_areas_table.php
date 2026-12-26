<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coverage_areas', function (Blueprint $table) {
            if (! Schema::hasColumn('coverage_areas', 'local_problem_profile')) {
                $table->text('local_problem_profile')->nullable()->after('presence_description');
            }
            if (! Schema::hasColumn('coverage_areas', 'dispatch_route_note')) {
                $table->text('dispatch_route_note')->nullable()->after('posko_coverage_radius');
            }
        });
    }

    public function down(): void
    {
        Schema::table('coverage_areas', function (Blueprint $table) {
            if (Schema::hasColumn('coverage_areas', 'local_problem_profile')) {
                $table->dropColumn('local_problem_profile');
            }
            if (Schema::hasColumn('coverage_areas', 'dispatch_route_note')) {
                $table->dropColumn('dispatch_route_note');
            }
        });
    }
};
