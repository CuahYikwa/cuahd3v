<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('short_description', 500);
            $table->longText('description');
            $table->string('price_label', 120)->nullable(); // Misal: "Mulai Rp 150.000" atau "Konsultasi Harga"
            $table->decimal('price_numeric', 12, 2)->nullable();
            $table->text('work_process')->nullable(); // Tahapan pengerjaan layanan
            $table->text('additional_info')->nullable(); // Catatan tambahan
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['published', 'draft'])->default('published');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['status', 'is_featured', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};