<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('public_users')) {
            return;
        }

        Schema::table('public_users', function (Blueprint $table) {
            if (Schema::hasColumn('public_users', 'user_distric') && ! Schema::hasColumn('public_users', 'user_district')) {
                $table->renameColumn('user_distric', 'user_district');
            }
            if (Schema::hasColumn('public_users', 'user_catagory') && ! Schema::hasColumn('public_users', 'user_category')) {
                $table->renameColumn('user_catagory', 'user_category');
            }
        });

        Schema::table('public_users', function (Blueprint $table) {
            if (! Schema::hasColumn('public_users', 'user_city')) {
                $table->string('user_city', 120)->nullable()->after('user_district');
            }
            if (! Schema::hasColumn('public_users', 'user_school')) {
                $table->string('user_school', 180)->nullable()->after('user_city');
            }
            if (! Schema::hasColumn('public_users', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('user_category');
            }
            if (! Schema::hasColumn('public_users', 'remember_token')) {
                $table->rememberToken();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('public_users')) {
            return;
        }

        Schema::table('public_users', function (Blueprint $table) {
            if (Schema::hasColumn('public_users', 'google_id')) {
                $table->dropUnique(['google_id']);
                $table->dropColumn('google_id');
            }
            foreach (['user_city', 'user_school', 'remember_token'] as $column) {
                if (Schema::hasColumn('public_users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('public_users', function (Blueprint $table) {
            if (Schema::hasColumn('public_users', 'user_district') && ! Schema::hasColumn('public_users', 'user_distric')) {
                $table->renameColumn('user_district', 'user_distric');
            }
            if (Schema::hasColumn('public_users', 'user_category') && ! Schema::hasColumn('public_users', 'user_catagory')) {
                $table->renameColumn('user_category', 'user_catagory');
            }
        });
    }
};
