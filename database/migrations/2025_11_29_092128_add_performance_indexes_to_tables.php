<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexesToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Categories indexes (API optimized)
        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (!$this->hasIndex('categories', 'status')) {
                    $table->index('status', 'idx_categories_status');
                }
                if (!$this->hasIndex('categories', 'order_no')) {
                    $table->index('order_no', 'idx_categories_order_no');
                }
                if (!$this->hasIndex('categories', ['status', 'order_no'])) {
                    $table->index(['status', 'order_no'], 'idx_categories_status_order');
                }
                if (!$this->hasIndex('categories', 'brand_id')) {
                    $table->index('brand_id', 'idx_categories_brand_id');
                }
            });
        }

        // Banners indexes
        if (Schema::hasTable('banners')) {
            Schema::table('banners', function (Blueprint $table) {
                if (!$this->hasIndex('banners', 'status')) {
                    $table->index('status', 'idx_banners_status');
                }
                if (!$this->hasIndex('banners', 'order_no')) {
                    $table->index('order_no', 'idx_banners_order_no');
                }
                if (!$this->hasIndex('banners', ['status', 'order_no'])) {
                    $table->index(['status', 'order_no'], 'idx_banners_status_order');
                }
            });
        }

        // Product Items indexes (API optimized)
        if (Schema::hasTable('product_items')) {
            Schema::table('product_items', function (Blueprint $table) {
                if (!$this->hasIndex('product_items', 'status')) {
                    $table->index('status', 'idx_product_items_status');
                }
                if (!$this->hasIndex('product_items', 'product_id')) {
                    $table->index('product_id', 'idx_product_items_product_id');
                }
                if (!$this->hasIndex('product_items', 'order_no')) {
                    $table->index('order_no', 'idx_product_items_order_no');
                }
                if (!$this->hasIndex('product_items', 'category_id')) {
                    $table->index('category_id', 'idx_product_items_category_id');
                }
                if (!$this->hasIndex('product_items', 'brand_id')) {
                    $table->index('brand_id', 'idx_product_items_brand_id');
                }
                if (!$this->hasIndex('product_items', ['status', 'order_no'])) {
                    $table->index(['status', 'order_no'], 'idx_product_items_status_order');
                }
                if (!$this->hasIndex('product_items', ['category_id', 'status', 'order_no'])) {
                    $table->index(['category_id', 'status', 'order_no'], 'idx_product_items_category_status_order');
                }
            });
        }

        // Featured Products indexes
        if (Schema::hasTable('featured_products')) {
            Schema::table('featured_products', function (Blueprint $table) {
                if (!$this->hasIndex('featured_products', 'status')) {
                    $table->index('status', 'idx_featured_products_status');
                }
                if (!$this->hasIndex('featured_products', 'product_items_id')) {
                    $table->index('product_items_id', 'idx_featured_products_item_id');
                }
                if (!$this->hasIndex('featured_products', ['status', 'order_no'])) {
                    $table->index(['status', 'order_no'], 'idx_featured_products_status_order');
                }
            });
        }

        // Blogs indexes
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (!$this->hasIndex('blogs', 'status')) {
                    $table->index('status', 'idx_blogs_status');
                }
                if (!$this->hasIndex('blogs', 'category_id')) {
                    $table->index('category_id', 'idx_blogs_category_id');
                }
            });
        }

        // Brands indexes
        if (Schema::hasTable('brands')) {
            Schema::table('brands', function (Blueprint $table) {
                if (!$this->hasIndex('brands', 'status')) {
                    $table->index('status', 'idx_brands_status');
                }
                if (!$this->hasIndex('brands', 'order_no')) {
                    $table->index('order_no', 'idx_brands_order_no');
                }
            });
        }

        // Meta Tags indexes
        if (Schema::hasTable('meta_tags')) {
            Schema::table('meta_tags', function (Blueprint $table) {
                if (!$this->hasIndex('meta_tags', 'category_id')) {
                    $table->index('category_id', 'idx_meta_tags_category_id');
                }
                if (!$this->hasIndex('meta_tags', 'item_id')) {
                    $table->index('item_id', 'idx_meta_tags_item_id');
                }
                if (!$this->hasIndex('meta_tags', 'blog_id')) {
                    $table->index('blog_id', 'idx_meta_tags_blog_id');
                }
            });
        }

        // Contact Us indexes
        if (Schema::hasTable('contact_us')) {
            Schema::table('contact_us', function (Blueprint $table) {
                if (!$this->hasIndex('contact_us', 'status')) {
                    $table->index('status', 'idx_contact_us_status');
                }
                if (!$this->hasIndex('contact_us', 'brand_id')) {
                    $table->index('brand_id', 'idx_contact_us_brand_id');
                }
            });
        }

        // Sticky Images indexes
        if (Schema::hasTable('sticky_images')) {
            Schema::table('sticky_images', function (Blueprint $table) {
                if (!$this->hasIndex('sticky_images', 'status')) {
                    $table->index('status', 'idx_sticky_images_status');
                }
            });
        }

        // Products indexes
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!$this->hasIndex('products', 'category_id')) {
                    $table->index('category_id', 'idx_products_category_id');
                }
                if (!$this->hasIndex('products', 'status')) {
                    $table->index('status', 'idx_products_status');
                }
            });
        }

        // Item Images indexes (API optimized)
        if (Schema::hasTable('item_images')) {
            Schema::table('item_images', function (Blueprint $table) {
                if (!$this->hasIndex('item_images', 'item_id')) {
                    $table->index('item_id', 'idx_item_images_item_id');
                }
                if (!$this->hasIndex('item_images', 'status')) {
                    $table->index('status', 'idx_item_images_status');
                }
                if (!$this->hasIndex('item_images', 'order_no')) {
                    $table->index('order_no', 'idx_item_images_order_no');
                }
                if (!$this->hasIndex('item_images', ['item_id', 'status', 'order_no'])) {
                    $table->index(['item_id', 'status', 'order_no'], 'idx_item_images_item_status_order');
                }
            });
        }

        // Subscribers indexes (API optimized)
        if (Schema::hasTable('subscribers')) {
            Schema::table('subscribers', function (Blueprint $table) {
                if (!$this->hasIndex('subscribers', 'email')) {
                    $table->index('email', 'idx_subscribers_email');
                }
                if (!$this->hasIndex('subscribers', 'brand_id')) {
                    $table->index('brand_id', 'idx_subscribers_brand_id');
                }
                if (!$this->hasIndex('subscribers', ['email', 'brand_id'])) {
                    $table->index(['email', 'brand_id'], 'idx_subscribers_email_brand');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop indexes in reverse order
        $tables = [
            'subscribers' => ['idx_subscribers_email', 'idx_subscribers_brand_id', 'idx_subscribers_email_brand'],
            'item_images' => ['idx_item_images_item_id', 'idx_item_images_status', 'idx_item_images_order_no', 'idx_item_images_item_status_order'],
            'products' => ['idx_products_category_id', 'idx_products_status'],
            'sticky_images' => ['idx_sticky_images_status'],
            'contact_us' => ['idx_contact_us_status', 'idx_contact_us_brand_id'],
            'meta_tags' => ['idx_meta_tags_category_id', 'idx_meta_tags_item_id', 'idx_meta_tags_blog_id'],
            'brands' => ['idx_brands_status', 'idx_brands_order_no'],
            'blogs' => ['idx_blogs_status', 'idx_blogs_category_id'],
            'featured_products' => ['idx_featured_products_status', 'idx_featured_products_item_id', 'idx_featured_products_status_order'],
            'product_items' => ['idx_product_items_status', 'idx_product_items_product_id', 'idx_product_items_order_no', 'idx_product_items_category_id', 'idx_product_items_brand_id', 'idx_product_items_status_order', 'idx_product_items_category_status_order'],
            'banners' => ['idx_banners_status', 'idx_banners_order_no', 'idx_banners_status_order'],
            'categories' => ['idx_categories_status', 'idx_categories_order_no', 'idx_categories_status_order', 'idx_categories_brand_id'],
        ];

        foreach ($tables as $tableName => $indexes) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($indexes) {
                    foreach ($indexes as $index) {
                        $table->dropIndex($index);
                    }
                });
            }
        }
    }

    /**
     * Check if table has index
     */
    private function hasIndex($table, $columns)
    {
        try {
            if (!Schema::hasTable($table)) {
                return false;
            }
            $indexes = Schema::getConnection()->getDoctrineSchemaManager()->listTableIndexes($table);
            $columnArray = is_array($columns) ? $columns : [$columns];
            
            foreach ($indexes as $index) {
                if ($index->getColumns() === $columnArray) {
                    return true;
                }
            }
        } catch (\Exception $e) {
            // If we can't check, assume it doesn't exist
            return false;
        }
        return false;
    }
}
