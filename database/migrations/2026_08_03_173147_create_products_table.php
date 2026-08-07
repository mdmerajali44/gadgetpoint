<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();

            $table->string('brand_name')->nullable();
            $table->string('model_number')->nullable();
            $table->text('tags')->nullable();

            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('regular_price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();

            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('low_stock_quantity')->default(5);
            $table->string('stock_status')->default('in_stock');

            /*
            |--------------------------------------------------------------------------
            | Product Images
            |--------------------------------------------------------------------------
            */

            $table->string('image')->nullable();

            $table->json('gallery_images')->nullable();

            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->string('color')->nullable();
            $table->string('warranty')->nullable();
            $table->string('return_policy')->nullable();
            $table->string('weight')->nullable();
            $table->string('dimensions')->nullable();
            $table->string('material')->nullable();
            $table->string('country_of_origin')->nullable();
            $table->string('operating_system')->nullable();
            $table->string('connectivity')->nullable();

            $table->string('battery_capacity')->nullable();
            $table->string('charging_time')->nullable();
            $table->string('bluetooth_version')->nullable();
            $table->string('power_source')->nullable();

            $table->text('additional_specifications')->nullable();

            $table->string('video_link')->nullable();
            $table->string('user_manual')->nullable();
            $table->string('product_highlight')->nullable();

            $table->string('status')->default('draft');
            $table->boolean('is_featured')->default(false);

            $table->string('publish_type')->default('now');
            $table->timestamp('published_at')->nullable();

            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};