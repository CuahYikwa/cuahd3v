<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles', 'article_category_id')) {
                $table->foreignId('article_category_id')->nullable()->after('id')->constrained('article_categories')->nullOnDelete();
            }
            if (!Schema::hasColumn('articles', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('article_category_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('articles', 'title')) {
                $table->string('title')->after('user_id');
            }
            if (!Schema::hasColumn('articles', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }
            if (!Schema::hasColumn('articles', 'excerpt')) {
                $table->text('excerpt')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('articles', 'content')) {
                $table->longText('content')->after('excerpt');
            }
            if (!Schema::hasColumn('articles', 'thumbnail')) {
                $table->string('thumbnail')->nullable()->after('content');
            }
            if (!Schema::hasColumn('articles', 'status')) {
                $table->enum('status', ['published', 'draft'])->default('draft')->after('thumbnail');
            }
            if (!Schema::hasColumn('articles', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('articles', 'views_count')) {
                $table->unsignedInteger('views_count')->default(0)->after('published_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['article_category_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'article_category_id',
                'user_id',
                'title',
                'slug',
                'excerpt',
                'content',
                'thumbnail',
                'status',
                'published_at',
                'views_count',
            ]);
        });
    }
};