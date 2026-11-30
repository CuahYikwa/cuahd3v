<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('client_name', 150)->nullable();
            $table->string('short_description', 500);
            $table->longText('description');
            $table->string('technologies', 300); // Contoh: "Laravel 11, Tailwind CSS, MySQL"
            $table->date('project_date')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('thumbnail')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['published', 'draft'])->default('published');
            $table->timestamps();

            $table->index(['status', 'is_featured', 'project_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};