<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name_ne');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->text('bio_ne')->nullable();
            $table->text('bio_en')->nullable();
            $table->text('interview_ne')->nullable();
            $table->text('interview_en')->nullable();
            $table->string('photo')->nullable();
            $table->text('blur_placeholder')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->json('social_links')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('is_featured');
        });

        Schema::create('translators', function (Blueprint $table) {
            $table->id();
            $table->string('name_ne');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->text('bio_ne')->nullable();
            $table->text('bio_en')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name_ne');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->text('description_ne')->nullable();
            $table->text('description_en')->nullable();
            $table->string('icon', 60)->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('sort_order');
        });

        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->string('name_ne');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->text('description_ne')->nullable();
            $table->text('description_en')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
        });

        Schema::create('publishers', function (Blueprint $table) {
            $table->id();
            $table->string('name_ne');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->text('description_ne')->nullable();
            $table->text('description_en')->nullable();
            $table->string('logo')->nullable();
            $table->string('website')->nullable();
            $table->string('city')->nullable();
            $table->boolean('is_own_imprint')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publishers');
        Schema::dropIfExists('series');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('translators');
        Schema::dropIfExists('authors');
    }
};
