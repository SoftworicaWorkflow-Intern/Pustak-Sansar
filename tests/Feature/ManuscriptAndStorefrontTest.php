<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookFormat;
use App\Models\Category;
use App\Models\Manuscript;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManuscriptAndStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shop_and_devanagari_search(): void
    {
        $cat = Category::create([
            'name_ne' => 'उपन्यास',
            'name_en' => 'Novels',
            'slug' => 'novels',
        ]);

        $book = Book::create([
            'title_ne' => 'हिमाली बिहानी',
            'title_en' => 'Himalayan Morning',
            'slug' => 'himalayan-morning',
            'language' => 'Nepali',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $book->categories()->attach($cat);
        BookFormat::create([
            'book_id' => $book->id,
            'format' => 'paperback',
            'sku' => 'PS-HM-1',
            'price' => 450,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->get('/')->assertOk()->assertSee('पुस्तक संसार')->assertSee('https://facebook.com/pustaksansar');
        $this->get('/shop?q=' . urlencode('हिमाली'))->assertOk()->assertSee('हिमाली बिहानी');
        $this->get('/books/himalayan-morning')->assertOk()->assertSee('हिमाली बिहानी');
        $this->get('/categories/novels')->assertOk()->assertSee('हिमाली बिहानी');
        $this->get('/locale/en')->assertRedirect();
        $this->get('/api/search-suggestions?q=Himalayan')->assertOk()->assertJsonFragment(['slug' => 'himalayan-morning']);
        $this->get('/sitemap.xml')->assertOk()->assertHeader('content-type', 'application/xml');
    }

    public function test_public_pages_blog_events_and_404(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('पुस्तक संसार')->assertSee('https://facebook.com/pustaksansar');
        $this->get('/shop?category=novels&sort=bestselling')->assertOk();
        $this->get('/authors')->assertOk();
        $this->get('/blog')->assertOk();
        $this->get('/events')->assertOk();
        $this->get('/submit-manuscript')->assertOk();
        $this->get('/track-manuscript?code=MS-2026-1001')->assertOk()->assertSee('Morning Over Phewa Lake');
        $this->get('/page/about-us')->assertOk();
        $this->get('/page/our-story')->assertOk();
        $this->get('/page/publishing-services')->assertNotFound();
        $this->get('/contact')->assertOk();
        $this->get('/non-existent-route-xyz')->assertNotFound();

        $admin = \App\Models\User::where('email', 'admin@pustaksansar.com.np')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard')->assertSee('Toggle Fullscreen');
        $this->actingAs($admin)->get('/admin/books?q=Shadow')->assertOk()->assertSee('Shadow of Sagarmatha');
        $this->actingAs($admin)->get('/admin/manuscripts')->assertOk()->assertSee('MS-2026-1001');
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
    }

    public function test_manuscript_submission_and_tracking(): void
    {
        Storage::fake('local');

        $file = UploadedFile::fake()->create('sample-chapter.pdf', 250, 'application/pdf');

        $response = $this->post(route('manuscripts.store'), [
            'author_name' => 'Bimala Khadka',
            'email' => 'bimala@example.com',
            'phone' => '9849112233',
            'title_ne' => 'नयाँ क्षितिज',
            'title_en' => 'New Horizon',
            'genre' => 'Novels',
            'language' => 'Nepali',
            'synopsis' => 'A heartfelt story set in the foothills of western Nepal exploring community resilience.',
            'sample_file' => $file,
        ]);

        $ms = Manuscript::first();
        $this->assertNotNull($ms);
        $response->assertRedirect(route('manuscripts.track', ['code' => $ms->tracking_code]));

        $this->get(route('manuscripts.track', ['code' => $ms->tracking_code]))
            ->assertOk()
            ->assertSee('New Horizon');
    }
}
