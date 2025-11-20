<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'is_published')) {
                $table->boolean('is_published')->default(false)->after('post_date');
            }

            if (!Schema::hasColumn('posts', 'views_count')) {
                $table->unsignedBigInteger('views_count')->default(0)->after('is_published');
            }
        });

        if (Schema::hasColumn('posts', 'is_published')) {
            DB::table('posts')
                ->whereNull('is_published')
                ->update(['is_published' => true]);
        }

        if (Schema::hasColumn('posts', 'views_count')) {
            DB::table('posts')
                ->whereNull('views_count')
                ->update(['views_count' => 0]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'views_count')) {
                $table->dropColumn('views_count');
            }

            if (Schema::hasColumn('posts', 'is_published')) {
                $table->dropColumn('is_published');
            }
        });
    }
};

