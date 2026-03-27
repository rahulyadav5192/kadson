<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::table('product_items', function (Blueprint $table) {
            if (!Schema::hasColumn('product_items', 'heights')) {
                $table->json('heights')->nullable()->after('description');
            }

            if (!Schema::hasColumn('product_items', 'base_material')) {
                $table->string('base_material')->nullable()->after('heights');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_items', function (Blueprint $table) {
            if (Schema::hasColumn('product_items', 'base_material')) {
                $table->dropColumn('base_material');
            }

            if (Schema::hasColumn('product_items', 'heights')) {
                $table->dropColumn('heights');
            }
        });
    }
};
