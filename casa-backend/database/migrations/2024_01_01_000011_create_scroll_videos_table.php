<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('scroll_videos', function (Blueprint $table) {
            $table->id();
            $table->string('cloudflare_video_id');
            $table->string('cloudflare_thumbnail_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('position')->default(0);
            $table->integer('views_count')->default(0);
            $table->integer('likes_count')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('scroll_video_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('scroll_videos')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->float('x_position');
            $table->float('y_position');
            $table->timestamps();
        });

        Schema::create('scroll_video_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('scroll_videos')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scroll_video_likes');
        Schema::dropIfExists('scroll_video_products');
        Schema::dropIfExists('scroll_videos');
    }
};
