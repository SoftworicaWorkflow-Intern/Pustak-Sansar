<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title_ne');
            $table->string('title_en');
            $table->string('slug')->unique();
            $table->string('subtitle_ne')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->longText('description_ne')->nullable();
            $table->longText('description_en')->nullable();
            $table->longText('toc_ne')->nullable();
            $table->longText('toc_en')->nullable();
            $table->string('isbn', 32)->nullable()->unique();
            $table->foreignId('publisher_id')->nullable()->constrained('publishers')->nullOnDelete();
            $table->foreignId('series_id')->nullable()->constrained('series')->nullOnDelete();
            $table->unsignedInteger('series_number')->nullable();
            $table->string('language', 40)->default('Nepali');
            $table->unsignedInteger('pages')->nullable();
            $table->string('edition', 60)->nullable();
            $table->unsignedSmallInteger('publication_year_bs')->nullable();
            $table->unsignedSmallInteger('publication_year_ad')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('cover_thumb')->nullable();
            $table->text('cover_blur')->nullable();
            $table->json('gallery')->nullable();
            $table->string('sample_pdf')->nullable();
            $table->boolean('is_pustak_sansar_original')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_book_of_month')->default(false);
            $table->boolean('is_upcoming')->default(false);
            $table->date('preorder_release_date')->nullable();
            $table->string('status', 30)->default('published');
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->unsignedInteger('sales_count')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('isbn');
            $table->index('status');
            $table->index('published_at');
            $table->index(['status', 'is_bestseller']);
            $table->index(['status', 'is_pustak_sansar_original']);
            $table->index('language');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE books ADD FULLTEXT books_fulltext_idx (title_ne, title_en, subtitle_ne, subtitle_en, description_ne, description_en)');
        }

        Schema::create('book_formats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('format', 30); // paperback, hardcover, ebook
            $table->string('sku', 64)->unique();
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);
            $table->unsignedInteger('weight_grams')->default(350);
            $table->string('ebook_file')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['book_id', 'format']);
            $table->index(['format', 'is_active']);
        });

        Schema::create('author_book', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('authors')->cascadeOnDelete();
            $table->string('role', 30)->default('author');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unique(['book_id', 'author_id']);
        });

        Schema::create('book_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->unique(['book_id', 'category_id']);
        });

        Schema::create('book_translator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('translator_id')->constrained('translators')->cascadeOnDelete();
            $table->unique(['book_id', 'translator_id']);
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->string('title')->nullable();
            $table->text('comment')->nullable();
            $table->boolean('is_verified_purchase')->default(false);
            $table->string('status', 20)->default('approved'); // pending, approved, rejected
            $table->timestamps();
            $table->softDeletes();

            $table->index(['book_id', 'status']);
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('book_translator');
        Schema::dropIfExists('book_category');
        Schema::dropIfExists('author_book');
        Schema::dropIfExists('book_formats');
        Schema::dropIfExists('books');
    }
};
