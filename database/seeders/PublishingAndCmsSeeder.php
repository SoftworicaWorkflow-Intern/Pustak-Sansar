<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Manuscript;
use App\Models\ManuscriptNote;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Subscriber;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class PublishingAndCmsSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::where('email', 'editor@pustaksansar.com.np')->first();
        $customer = User::where('email', 'reader@pustaksansar.com.np')->first();
        $authors = Author::all();
        $samplePdf = AssetGenerator::ensureSamplePdf();

        $banners = [
            [
                'title_ne' => 'हिमाली बिहानीसँगै नयाँ नेपाली पुस्तकहरू',
                'title_en' => 'New Nepali Books for Brighter Tomorrows',
                'subtitle_ne' => 'पुस्तक संसारको विशेष शरद ऋतु प्रकाशन — मौलिक उपन्यास, कविता र इतिहास एकै थलोमा।',
                'subtitle_en' => 'Discover Pustak Sansar Originals, award-winning Nepali novels, and timeless Himalayan non-fiction with nationwide delivery.',
                'cta_text_ne' => 'पुस्तकहरू हेर्नुहोस्',
                'cta_text_en' => 'Explore Catalog',
                'cta_url' => '/shop',
                'badge_ne' => 'नयाँ प्रकाशन २०८३',
                'badge_en' => 'New Season Releases',
                'position' => 'hero',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title_ne' => 'तपाईंको पाण्डुलिपि प्रकाशनको पर्खाइमा छ?',
                'title_en' => 'Have a Manuscript Ready for the World?',
                'subtitle_ne' => 'सम्पादन, आवरण डिजाइनदेखि देशव्यापी वितरणसम्म — पुस्तक संसार स्रष्टाहरूको साथमा छ।',
                'subtitle_en' => 'Submit your Nepali or English manuscript to our editorial board for review, editing, and full publishing support.',
                'cta_text_ne' => 'पाण्डुलिपि पठाउनुहोस्',
                'cta_text_en' => 'Submit Manuscript',
                'cta_url' => '/submit-manuscript',
                'badge_ne' => 'लेखक आह्वान',
                'badge_en' => 'Open Submissions',
                'position' => 'hero',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title_ne' => 'रु १,५०० माथिको अर्डरमा निःशुल्क डेलिभरी',
                'title_en' => 'Free Kathmandu Valley Delivery Above NPR 1,500',
                'subtitle_ne' => 'eSewa, Khalti, Fonepay QR र Cash on Delivery मार्फत सहज भुक्तानी।',
                'subtitle_en' => 'Pay seamlessly via eSewa, Khalti, Fonepay QR, or Cash on Delivery anywhere in Nepal.',
                'cta_text_ne' => 'बेस्टसेलर किन्नुहोस्',
                'cta_text_en' => 'Shop Bestsellers',
                'cta_url' => '/shop?sort=bestselling',
                'badge_ne' => 'विशेष अफर',
                'badge_en' => 'Reader Offer',
                'position' => 'hero',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(['title_en' => $banner['title_en']], $banner);
        }

        $posts = [
            [
                'title_ne' => 'नेपाली आख्यानमा हिमाली जनजीवनको चित्रण',
                'title_en' => 'Mountain Memory in Contemporary Nepali Fiction',
                'slug' => 'mountain-memory-contemporary-nepali-fiction',
                'category' => 'Literary Criticism',
                'excerpt_ne' => 'पछिल्लो दशकका नेपाली उपन्यासहरूले कसरी स्थानीय बोलीचाली र हिमाली भूगोललाई जीवन्त बनाएका छन्?',
                'excerpt_en' => 'How contemporary Nepali novelists weave regional dialects, migration stories, and Himalayan geography into enduring prose.',
                'reading_time_minutes' => 6,
            ],
            [
                'title_ne' => 'पाण्डुलिपि तयार पार्दा ध्यान दिनुपर्ने पाँच कुरा',
                'title_en' => 'Five Essentials Before Submitting Your Manuscript',
                'slug' => 'five-essentials-before-submitting-manuscript',
                'category' => 'Craft & Publishing',
                'excerpt_ne' => 'प्रकाशन गृहमा पाण्डुलिपि पठाउनु अघि लेखकले अपनाउनुपर्ने सम्पादन र संरचनाका व्यावहारिक टिप्स।',
                'excerpt_en' => 'Practical editorial advice from Pustak Sansar editors on synopsis writing, pacing, and preparing clean chapters.',
                'reading_time_minutes' => 5,
            ],
            [
                'title_ne' => 'बालसाहित्य र मातृभाषा पठनको महत्त्व',
                'title_en' => 'Why Mother-Tongue Children’s Books Matter in Nepal',
                'slug' => 'mother-tongue-childrens-books-nepal',
                'category' => 'Reading Culture',
                'excerpt_ne' => 'बालबालिकामा कल्पनाशीलता र भाषिक जग बलियो बनाउन नेपाली, नेवारी र मैथिली बालपुस्तकहरूको भूमिका।',
                'excerpt_en' => 'Building lifelong curiosity and cultural confidence through illustrated storybooks in Nepali, Newari, and Maithili.',
                'reading_time_minutes' => 4,
            ],
            [
                'title_ne' => 'काठमाडौंका पुराना पुस्तकालय र चिया गफ',
                'title_en' => 'Old Bookshops and Literary Tea Tables of Kathmandu',
                'slug' => 'old-bookshops-literary-tea-kathmandu',
                'category' => 'Cultural Essay',
                'excerpt_ne' => 'बागबजारदेखि पाटन ढोकासम्मका पुस्तक पसल र साहित्यिक बहसहरूको संस्मरण।',
                'excerpt_en' => 'A nostalgic walk from Bagbazar to Patan Dhoka celebrating Nepal’s independent bookshops and reader circles.',
                'reading_time_minutes' => 7,
            ],
        ];

        foreach ($posts as $idx => $post) {
            BlogPost::updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, [
                    'content_ne' => "<p>{$post['excerpt_ne']}</p><p>नेपाली साहित्यको इतिहासमा प्रत्येक पुस्ताले आफ्ना समयका प्रश्न, सङ्घर्ष र सपनालाई अक्षरमा उतारेको छ। पुस्तक संसार प्रकाशनले गुणस्तरीय सम्पादन, सन्तुलित भाषाशैली र पाठकमैत्री मुद्रणमार्फत नयाँ र स्थापित दुवै पुस्ताका स्रष्टालाई जोड्ने प्रयास गर्दै आएको छ।</p><p>देशभरका पाठकहरूको उत्साह र स्थानीय पुस्तकालयहरूको सक्रियताले नेपाली पठन संस्कृतिमा नयाँ ऊर्जा थपेको छ।</p>",
                    'content_en' => "<p>{$post['excerpt_en']}</p><p>Across Nepal’s literary landscape, new writers are exploring themes of belonging, ecological change, and urban transformation with remarkable freshness. At Pustak Sansar, our editorial desk collaborates closely with authors from manuscript inception to nationwide distribution.</p><p>Whether you read in print over morning chiya or on an e-reader abroad, every Nepali book carries a piece of shared heritage.</p>",
                    'author_id' => $authors[$idx % $authors->count()]?->id,
                    'user_id' => $editor?->id,
                    'status' => 'published',
                    'published_at' => now()->subDays(($idx + 1) * 4),
                    'meta_title' => $post['title_en'] . ' | Pustak Sansar Journal',
                    'meta_description' => $post['excerpt_en'],
                ])
            );
        }

        $events = [
            [
                'title_ne' => '‘सगरमाथाको छाया’ पुस्तक विमोचन तथा लेखक संवाद',
                'title_en' => 'Book Launch & Author Dialogue: Shadow of Sagarmatha',
                'slug' => 'shadow-of-sagarmatha-launch-kathmandu',
                'event_type' => 'launch',
                'venue_ne' => 'नेपाल प्रज्ञा प्रतिष्ठान, कमलादी',
                'venue_en' => 'Nepal Academy Hall, Kamaladi',
                'city' => 'Kathmandu',
                'starts_at' => now()->addDays(9)->setTime(15, 0),
                'ends_at' => now()->addDays(9)->setTime(17, 30),
                'capacity' => 180,
                'is_featured' => true,
            ],
            [
                'title_ne' => 'पोखरा साहित्य साँझ र कविता वाचन',
                'title_en' => 'Pokhara Literary Evening & Poetry Reading',
                'slug' => 'pokhara-literary-evening-poetry',
                'event_type' => 'reading',
                'venue_ne' => 'हिमालयन रीडर्स लाउन्ज, लेकसाइड',
                'venue_en' => 'Himalayan Readers Lounge, Lakeside',
                'city' => 'Pokhara',
                'starts_at' => now()->addDays(16)->setTime(16, 30),
                'ends_at' => now()->addDays(16)->setTime(18, 30),
                'capacity' => 90,
                'is_featured' => true,
            ],
            [
                'title_ne' => 'नवलेखक पाण्डुलिपि कार्यशाला र हस्ताक्षर कार्यक्रम',
                'title_en' => 'Emerging Writers Workshop & Book Signing',
                'slug' => 'emerging-writers-workshop-patan',
                'event_type' => 'signing',
                'venue_ne' => 'पाटन ढोका यलमाया केन्द्र',
                'venue_en' => 'Yalamaya Kendra, Patan Dhoka',
                'city' => 'Lalitpur',
                'starts_at' => now()->addDays(24)->setTime(14, 0),
                'ends_at' => now()->addDays(24)->setTime(17, 0),
                'capacity' => 120,
                'is_featured' => false,
            ],
        ];

        foreach ($events as $ev) {
            $event = Event::updateOrCreate(['slug' => $ev['slug']], array_merge($ev, [
                'description_ne' => "{$ev['title_ne']} मा लेखकहरूसँग प्रत्यक्ष संवाद, पुस्तक हस्ताक्षर र पाठक भेटघाट आयोजना गरिएको छ। प्रवेश निःशुल्क (RSVP आवश्यक) रहेको छ।",
                'description_en' => "Join readers, critics, and authors for {$ev['title_en']} featuring live readings, moderated Q&A, and signed copies available on-site.",
                'status' => 'upcoming',
            ]));

            if ($customer) {
                EventRsvp::updateOrCreate(
                    ['event_id' => $event->id, 'email' => $customer->email],
                    [
                        'user_id' => $customer->id,
                        'name' => $customer->name,
                        'phone' => '9841234567',
                        'guests_count' => 1,
                        'status' => 'confirmed',
                    ]
                );
            }
        }

        $pages = [
            ['about-us', 'हाम्रो बारेमा', 'About Us'],
            ['our-story', 'हाम्रो यात्रा', 'Our Story'],
            ['wholesale', 'थोक तथा संस्थागत अर्डर', 'Wholesale & Bulk Orders'],
            ['faq', 'बारम्बार सोधिने प्रश्नहरू', 'Frequently Asked Questions'],
            ['shipping-returns', 'डेलिभरी तथा फिर्ता नीति', 'Shipping & Returns'],
            ['privacy-policy', 'गोपनीयता नीति', 'Privacy Policy'],
            ['terms', 'नियम र सर्तहरू', 'Terms & Conditions'],
        ];

        foreach ($pages as [$slug, $titleNe, $titleEn]) {
            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title_ne' => $titleNe,
                    'title_en' => $titleEn,
                    'content_ne' => "<h2>{$titleNe} — पुस्तक संसार</h2><p>पुस्तक संसार (Pustak Sansar) नेपाली भाषा, साहित्य, अनुसन्धान र पठन संस्कृतिको प्रवर्द्धनमा समर्पित आधुनिक प्रकाशन गृह र अनलाइन पुस्तक पसल हो। हामी नेपालका ७७ वटै जिल्लामा गुणस्तरीय पुस्तक पुर्‍याउन प्रतिबद्ध छौं।</p><ul><li>पेशेवर सम्पादन, प्रूफ रिडिङ तथा आवरण डिजाइन</li><li>देशव्यापी छिटो र सुरक्षित डेलिभरी</li><li>eSewa, Khalti, Fonepay QR र Cash on Delivery सुविधा</li></ul>",
                    'content_en' => "<h2>{$titleEn} — Pustak Sansar</h2><p><strong>Pustak Sansar</strong> (<em>Nepali Books • Better Tomorrows</em>) is a Kathmandu-based literary publisher and nationwide online bookstore dedicated to making Nepali and Himalayan books accessible to every home, school, and library.</p><p>From careful editorial curation and beautiful bookmaking to reliable delivery across Kathmandu Valley and all 77 districts of Nepal, we champion readers and writers alike.</p>",
                    'is_published' => true,
                    'meta_title' => "{$titleEn} | Pustak Sansar",
                    'meta_description' => "{$titleEn} at Pustak Sansar — Nepali Books • Better Tomorrows.",
                ]
            );
        }

        $testimonials = [
            ['प्रज्ञा अधिकारी', 'Pragya Adhikari', 'साहित्य पाठक, काठमाडौं', 'Avid Reader, Kathmandu', 'पुस्तक संसारको छपाइ, कागजको गुणस्तर र समयमै हुने होम डेलिभरी साँच्चै प्रशंसनीय छ।', 'The print craftsmanship and prompt Kathmandu delivery from Pustak Sansar are unmatched. Every book arrives lovingly packed.'],
            ['डा. रवीन्द्र मिश्र', 'Dr. Rabindra Mishra', 'इतिहासकार, पाटन', 'Historian, Patan', 'नयाँ र पुराना नेपाली स्रष्टाहरूलाई एकै डिजिटल मञ्चमा खोज्न र किन्न निकै सजिलो भएको छ।', 'Having both Pustak Sansar Originals and classic Nepali publishers in one clean bilingual storefront is a gift for researchers.'],
            ['सुनिता गुरुङ', 'Sunita Gurung', 'पुस्तकालय प्रमुख, पोखरा', 'School Librarian, Pokhara', 'हाम्रो विद्यालय पुस्तकालयका लागि बालपुस्तक र थोक अर्डर सधैं सहज र भरपर्दो रह्यो।', 'Our Pokhara school library relies on Pustak Sansar for bulk orders of Nepali children’s books every semester.'],
        ];

        foreach ($testimonials as $idx => [$nameNe, $nameEn, $roleNe, $roleEn, $quoteNe, $quoteEn]) {
            Testimonial::updateOrCreate(
                ['name_en' => $nameEn],
                [
                    'name_ne' => $nameNe,
                    'role_ne' => $roleNe,
                    'role_en' => $roleEn,
                    'quote_ne' => $quoteNe,
                    'quote_en' => $quoteEn,
                    'rating' => 5,
                    'is_featured' => true,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        $manuscript = Manuscript::updateOrCreate(
            ['tracking_code' => 'MS-2026-1001'],
            [
                'user_id' => $customer?->id,
                'author_name' => 'बिमला खड्का',
                'email' => 'bimala.author@example.com',
                'phone' => '9849001122',
                'city' => 'Pokhara',
                'author_bio' => 'पोखरामा रहेर विगत आठ वर्षदेखि कथा र निबन्ध लेख्दै आएकी स्रष्टा।',
                'title_ne' => 'फेवातालको बिहान',
                'title_en' => 'Morning Over Phewa Lake',
                'genre' => 'Novels',
                'language' => 'Nepali',
                'estimated_words' => 62000,
                'target_audience' => 'General literary fiction readers and young adults',
                'synopsis' => 'पोखराको बदलिँदो सहर, पर्यटन र तीन पुस्ताको पारिवारिक सम्बन्धलाई समेटेर लेखिएको सामाजिक उपन्यास।',
                'sample_file_path' => $samplePdf,
                'sample_file_name' => 'phewa-morning-sample.pdf',
                'status' => 'under_review',
                'assigned_editor_id' => $editor?->id,
                'submitted_at' => now()->subDays(6),
                'reviewed_at' => now()->subDays(2),
            ]
        );

        ManuscriptNote::updateOrCreate(
            ['manuscript_id' => $manuscript->id, 'note' => 'Strong opening chapters with authentic Pokhara setting.'],
            [
                'user_id' => $editor?->id,
                'is_visible_to_author' => true,
                'email_sent' => true,
            ]
        );

        Subscriber::updateOrCreate(
            ['email' => 'reader@pustaksansar.com.np'],
            ['name' => 'Aarav Sharma', 'locale' => 'ne', 'is_active' => true, 'subscribed_at' => now()]
        );

        ContactMessage::updateOrCreate(
            ['email' => 'library@example.edu.np', 'subject' => 'Bulk Order Inquiry for 120 Nepali Storybooks'],
            [
                'name' => 'Gandaki Model School Library',
                'phone' => '061-520112',
                'inquiry_type' => 'wholesale',
                'message' => 'We would like a quotation for 120 Nepali children and fiction books with institutional discount.',
                'status' => 'new',
            ]
        );

        $settings = [
            ['site_name_ne', 'पुस्तक संसार', 'general'],
            ['site_name_en', 'Pustak Sansar', 'general'],
            ['tagline', 'Nepali Books • Better Tomorrows', 'general'],
            ['contact_email', 'namaste@pustaksansar.com.np', 'contact'],
            ['contact_phone', '+977-01-5342100', 'contact'],
            ['contact_address', 'Bagbazar-28, Kathmandu, Nepal', 'contact'],
            ['free_shipping_notice_ne', 'रु १,५०० माथिको अर्डरमा काठमाडौं उपत्यका भित्र निःशुल्क डेलिभरी!', 'shipping'],
            ['free_shipping_notice_en', 'Free delivery inside Kathmandu Valley on orders above NPR 1,500!', 'shipping'],
            ['facebook_url', 'https://facebook.com/pustaksansar', 'social'],
            ['instagram_url', 'https://instagram.com/pustaksansar', 'social'],
            ['youtube_url', 'https://youtube.com/@pustaksansar', 'social'],
            ['tiktok_url', 'https://tiktok.com/@pustaksansar', 'social'],
            ['x_url', 'https://x.com/pustaksansar', 'social'],
            ['seo_default_title', 'Pustak Sansar (पुस्तक संसार) — Nepali Books • Better Tomorrows', 'seo'],
            ['seo_default_description', 'Shop Nepali novels, poetry, history, children’s books, and Pustak Sansar Originals online with eSewa, Khalti & Cash on Delivery.', 'seo'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            Setting::setValue($key, $value, $group);
        }
    }
}
