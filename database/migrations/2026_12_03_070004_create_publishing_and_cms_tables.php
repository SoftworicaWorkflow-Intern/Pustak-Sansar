<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manuscripts', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('city', 100)->nullable();
            $table->text('author_bio')->nullable();
            $table->string('title_ne')->nullable();
            $table->string('title_en');
            $table->string('genre', 80);
            $table->string('language', 40)->default('Nepali');
            $table->unsignedInteger('estimated_words')->nullable();
            $table->string('target_audience')->nullable();
            $table->longText('synopsis');
            $table->string('sample_file_path');
            $table->string('sample_file_name');
            $table->string('status', 30)->default('received'); // received, under_review, revision_requested, accepted, rejected
            $table->foreignId('assigned_editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tracking_code');
            $table->index('status');
        });

        Schema::create('manuscript_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manuscript_id')->constrained('manuscripts')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note');
            $table->boolean('is_visible_to_author')->default(false);
            $table->boolean('email_sent')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title_ne');
            $table->string('title_en');
            $table->string('slug')->unique();
            $table->text('excerpt_ne')->nullable();
            $table->text('excerpt_en')->nullable();
            $table->longText('content_ne')->nullable();
            $table->longText('content_en')->nullable();
            $table->string('category', 80)->default('Literary Essay');
            $table->foreignId('author_id')->nullable()->constrained('authors')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('featured_image')->nullable();
            $table->unsignedSmallInteger('reading_time_minutes')->default(4);
            $table->string('status', 20)->default('published');
            $table->timestamp('published_at')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('status');
            $table->index('published_at');
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title_ne');
            $table->string('title_en');
            $table->string('slug')->unique();
            $table->longText('description_ne')->nullable();
            $table->longText('description_en')->nullable();
            $table->string('event_type', 40)->default('launch'); // launch, signing, reading, workshop
            $table->string('venue_ne');
            $table->string('venue_en');
            $table->string('city', 80)->default('Kathmandu');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('upcoming');
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('status');
            $table->index('starts_at');
        });

        Schema::create('event_rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->unsignedSmallInteger('guests_count')->default(1);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('confirmed');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title_ne');
            $table->string('title_en');
            $table->string('slug')->unique();
            $table->longText('content_ne')->nullable();
            $table->longText('content_en')->nullable();
            $table->string('template', 40)->default('default');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title_ne');
            $table->string('title_en');
            $table->string('subtitle_ne')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->string('cta_text_ne', 80)->nullable();
            $table->string('cta_text_en', 80)->nullable();
            $table->string('cta_url')->nullable();
            $table->string('badge_ne', 80)->nullable();
            $table->string('badge_en', 80)->nullable();
            $table->string('image')->nullable();
            $table->string('position', 30)->default('hero');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name_ne');
            $table->string('name_en');
            $table->string('role_ne')->nullable();
            $table->string('role_en')->nullable();
            $table->text('quote_ne');
            $table->text('quote_en');
            $table->string('avatar')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->string('locale', 5)->default('ne');
            $table->boolean('is_active')->default(true);
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('group', 50)->default('general');
            $table->string('type', 30)->default('text');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('subject');
            $table->string('inquiry_type', 40)->default('general');
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->text('admin_reply')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('description');
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('event_rsvps');
        Schema::dropIfExists('events');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('manuscript_notes');
        Schema::dropIfExists('manuscripts');
    }
};
