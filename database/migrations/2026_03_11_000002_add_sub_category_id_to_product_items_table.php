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
            if (!Schema::hasColumn('product_items', 'sub_category_id')) {
                $table->unsignedBigInteger('sub_category_id')->nullable()->after('category_id');
                $table->index('sub_category_id', 'idx_product_items_sub_category_id');
                $table->foreign('sub_category_id')
                    ->references('id')
                    ->on('sub_categories')
                    ->onDelete('set null');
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
            if (Schema::hasColumn('product_items', 'sub_category_id')) {
                $table->dropForeign(['sub_category_id']);
                $table->dropIndex('idx_product_items_sub_category_id');
                $table->dropColumn('sub_category_id');
            }
        });
    }
};

