<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * The existing admins table was created outside this migration set and
         * its id type may not match Laravel's default foreignId type. Keep the
         * ownership columns un-constrained so this also works with that schema.
         */
        if (! Schema::hasColumn('categories', 'admin_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->unsignedBigInteger('admin_id')
                    ->nullable()
                    ->after('id')
                    ->index();
            });
        }

        if (! Schema::hasColumn('products', 'admin_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('admin_id')
                    ->nullable()
                    ->after('id')
                    ->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'admin_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('admin_id');
            });
        }

        if (Schema::hasColumn('categories', 'admin_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('admin_id');
            });
        }
    }
};
