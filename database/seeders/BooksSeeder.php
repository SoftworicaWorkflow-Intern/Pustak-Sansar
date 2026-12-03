<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookFormat;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Series;
use App\Models\Translator;
use Illuminate\Database\Seeder;

class BooksSeeder extends Seeder
{
    public function run(): void
    {
        $samplePdf = AssetGenerator::ensureSamplePdf();
        $categories = Category::all()->keyBy('slug');
        $publishers = Publisher::all()->keyBy('slug');
        $authors = Author::all()->values();
        $series = Series::all()->values();
        $translators = Translator::all()->values();

        $catalog = [
            // Novels (6)
            ['सगरमाथाको छाया', 'Shadow of Sagarmatha', 'novels', 'Nepali', 495, true, true, true],
            ['सेती किनारको साँझ', 'Evening by the Seti River', 'novels', 'Nepali', 540, true, true, false],
            ['पहाड र परेवा', 'Mountains and Doves', 'novels', 'Nepali', 460, true, false, false],
            ['कर्णालीको डायरी', 'Chronicles of Karnali', 'novels', 'Nepali', 580, false, true, false],
            ['काठमाण्डौ कोलाहल', 'Kathmandu Resonance', 'novels', 'English', 650, true, false, false],
            ['अधुरो पत्र', 'The Unfinished Letter', 'novels', 'Nepali', 420, false, false, false],

            // Short Stories (5)
            ['चियापसलका कथाहरू', 'Stories from the Tea Stall', 'short-stories', 'Nepali', 360, true, true, false],
            ['सुनकोशीका लहरहरू', 'Waves of Sunkoshi', 'short-stories', 'Nepali', 380, true, false, false],
            ['पाटनका गल्लीहरू', 'Alleys of Patan', 'short-stories', 'Newari', 410, false, false, false],
            ['देउरालीको घाम', 'Sunlight on Deurali', 'short-stories', 'Nepali', 350, true, false, false],
            ['मिथिलाका साँझहरू', 'Evenings of Mithila', 'short-stories', 'Maithili', 390, false, false, false],

            // Poetry (5)
            ['गुराँसको गीत', 'Songs of the Rhododendron', 'poetry', 'Nepali', 295, true, true, false],
            ['मौन हिमाल', 'Silent Peaks', 'poetry', 'Nepali', 320, true, false, false],
            ['अक्षरको आकाश', 'Sky of Syllables', 'poetry', 'Nepali', 280, false, false, false],
            ['झरी र जून', 'Monsoon and Moonlight', 'poetry', 'Nepali', 310, true, false, false],
            ['नेवाः सः', 'Voices of the Valley', 'poetry', 'Newari', 340, false, false, false],

            // Essays (5)
            ['समय र संवेदना', 'Time and Sensibility', 'essays', 'Nepali', 425, true, false, false],
            ['पठन संस्कृतिको खोजी', 'In Search of a Reading Culture', 'essays', 'Nepali', 450, true, true, false],
            ['गाउँ फर्कने बाटो', 'The Road Back to the Village', 'essays', 'Nepali', 395, false, false, false],
            ['काफी र कागज', 'Coffee and Paper', 'essays', 'Nepali', 375, true, false, false],
            ['हिमाली चिन्तन', 'Himalayan Reflections', 'essays', 'English', 520, false, false, false],

            // Biography (5)
            ['अमर स्रष्टाको जीवन', 'Life of an Immortal Creator', 'biography', 'Nepali', 620, true, true, false],
            ['पर्वतारोहीको आत्मवृत्तान्त', 'Memoir of a High-Altitude Guide', 'biography', 'Nepali', 680, true, false, false],
            ['साधनाका पचास वर्ष', 'Fifty Years of Devotion', 'biography', 'Nepali', 550, false, false, false],
            ['एक शिक्षिकाको डायरी', 'Diary of a Village Teacher', 'biography', 'Nepali', 475, true, false, false],
            ['जनकपुरदेखि काठमाडौंसम्म', 'From Janakpur to Kathmandu', 'biography', 'Nepali', 510, false, false, false],

            // History (5)
            ['मल्लकालीन नेपाल', 'Nepal in the Malla Era', 'history', 'Nepali', 850, true, true, false],
            ['नेपालको मुद्रण इतिहास', 'History of Printing in Nepal', 'history', 'Nepali', 790, true, false, false],
            ['लिच्छवि अभिलेख अध्ययन', 'Studies in Licchavi Inscriptions', 'history', 'Nepali', 920, false, false, false],
            ['हिमाली व्यापार मार्गहरू', 'Trans-Himalayan Trade Routes', 'history', 'English', 980, true, false, false],
            ['गोर्खा राज्यको उदय', 'Rise of the Gorkha Kingdom', 'history', 'Nepali', 760, false, false, false],

            // Religion & Philosophy (5)
            ['बुद्ध दर्शन र करुणा', 'Buddhist Philosophy & Compassion', 'religion-philosophy', 'Nepali', 540, true, true, false],
            ['पूर्वीय दर्शन परिचय', 'Introduction to Eastern Philosophy', 'religion-philosophy', 'Nepali', 610, true, false, false],
            ['योग र आन्तरिक शान्ति', 'Yoga and Inner Stillness', 'religion-philosophy', 'Nepali', 440, false, false, false],
            ['पशुपति क्षेत्रको आध्यात्मिक परम्परा', 'Sacred Traditions of Pashupati', 'religion-philosophy', 'Nepali', 590, false, false, false],
            ['ध्यानको विज्ञान', 'The Science of Mindfulness', 'religion-philosophy', 'Nepali', 480, true, false, false],

            // Children's Books (5)
            ['लालु र हिउँचितुवा', 'Lalu and the Snow Leopard', 'childrens-books', 'Nepali', 260, true, true, false],
            ['हजुरआमाको कथा बाकस', "Grandmother's Story Box", 'childrens-books', 'Nepali', 275, true, false, false],
            ['जूनताराको देशमा', 'In the Land of Moonbeams', 'childrens-books', 'Nepali', 250, false, false, false],
            ['साना वैज्ञानिक मुना', 'Muna the Young Scientist', 'childrens-books', 'Nepali', 290, true, false, false],
            ['नेपाली वर्णमाला चित्रकथा', 'Nepali Alphabet Picture Tales', 'childrens-books', 'Nepali', 320, false, false, false],

            // Academic (4)
            ['नेपाली व्याकरण र रचना विज्ञान', 'Nepali Grammar & Composition', 'academic', 'Nepali', 560, true, false, false],
            ['नेपालको संविधान र शासन प्रणाली', 'Constitution & Governance of Nepal', 'academic', 'Nepali', 640, false, false, false],
            ['अर्थशास्त्रका आधारभूत सिद्धान्त', 'Foundations of Economics', 'academic', 'Nepali', 590, false, false, false],
            ['अनुसन्धान विधि र लेखन', 'Research Methodology & Academic Writing', 'academic', 'English', 690, true, false, false],

            // Self-Help (5)
            ['सफलताको नेपाली सूत्र', 'Nepali Principles of Meaningful Success', 'self-help', 'Nepali', 430, true, true, false],
            ['बिहानीको बानी', 'Morning Habits for Clarity', 'self-help', 'Nepali', 390, true, false, false],
            ['आर्थिक साक्षरता र बचत', 'Financial Wisdom for Youth', 'self-help', 'Nepali', 410, true, false, false],
            ['नेतृत्व र संवाद कला', 'Art of Leadership & Dialogue', 'self-help', 'Nepali', 460, false, false, false],
            ['सकारात्मक सोचको शक्ति', 'Power of Resilient Thinking', 'self-help', 'Nepali', 370, false, false, false],

            // Translations + Upcoming Pre-orders (4)
            ['समुद्रपारिका कथा (अनुवाद)', 'Tales Across the Sea', 'translations', 'Nepali', 520, true, true, false],
            ['विश्व कविता संकलन', 'Anthology of World Poetry', 'translations', 'Nepali', 480, true, false, false],
            ['हिमरेखा (आगामी कृति)', 'The Snowline (Upcoming Edition)', 'novels', 'Nepali', 560, true, false, false],
            ['मधेसको माटो (आगामी कृति)', 'Soil of Madhesh (Pre-Order)', 'essays', 'Maithili', 490, true, false, false],
        ];

        $publisherKeys = $publishers->keys()->values();

        foreach ($catalog as $idx => [$titleNe, $titleEn, $catSlug, $language, $price, $isOriginal, $isBestseller, $isBookOfMonth]) {
            $slug = str($titleEn)->slug()->toString() . '-' . ($idx + 1);
            $isUpcoming = $idx >= 52;
            $author = $authors[$idx % $authors->count()];
            $pubKey = $isOriginal ? 'pustak-sansar-publication' : $publisherKeys[$idx % $publisherKeys->count()];
            $publisher = $publishers[$pubKey];

            $coverData = AssetGenerator::makeBookCover($slug, $titleEn, $author->name_en, $idx);
            $pubYearAd = $isUpcoming ? 2027 : 2020 + ($idx % 7);
            $pubYearBs = $pubYearAd + 57;

            $book = Book::updateOrCreate(
                ['slug' => $slug],
                [
                    'title_ne' => $titleNe,
                    'title_en' => $titleEn,
                    'subtitle_ne' => $isOriginal ? 'पुस्तक संसारको मौलिक प्रकाशन' : 'नेपाली वाङ्मयको विशेष संस्करण',
                    'subtitle_en' => $isOriginal ? 'A Pustak Sansar Original Edition' : 'Special Literary Edition',
                    'description_ne' => "{$titleNe} नेपाली पाठकहरूका लागि गहिरो मानवीय अनुभव, सांस्कृतिक संवेदनशीलता र भाषाको सौन्दर्य समेटिएको पठनीय कृति हो। यस पुस्तकले पाठकलाई नयाँ चिन्तन र भावनात्मक यात्रामा लैजान्छ।",
                    'description_en' => "{$titleEn} brings together vivid storytelling, deep cultural insight, and refined literary craft. Carefully edited by Pustak Sansar for contemporary readers across Nepal and the diaspora.",
                    'toc_ne' => "१. भूमिका र प्रवेश\n२. पहिलो अध्याय: बिहानीको उज्यालो\n३. दोस्रो अध्याय: पहाड र स्मृति\n४. तेस्रो अध्याय: समयको प्रतिध्वनि\n५. उपसंहार",
                    'toc_en' => "1. Preface & Introduction\n2. Chapter One: Dawn Over the Ridge\n3. Chapter Two: Courtyards of Memory\n4. Chapter Three: Echoes of Time\n5. Epilogue",
                    'isbn' => sprintf('978-9937-%04d-%d', 1000 + $idx, ($idx + 3) % 9),
                    'publisher_id' => $publisher->id,
                    'series_id' => $idx % 3 === 0 ? $series[$idx % $series->count()]->id : null,
                    'series_number' => $idx % 3 === 0 ? (($idx % 5) + 1) : null,
                    'language' => $language,
                    'pages' => 140 + (($idx * 17) % 260),
                    'edition' => $idx % 4 === 0 ? '2nd Revised Edition' : '1st Edition',
                    'publication_year_bs' => $pubYearBs,
                    'publication_year_ad' => $pubYearAd,
                    'published_at' => $isUpcoming ? now()->addDays(25) : now()->subDays($idx * 6),
                    'cover_image' => $coverData['cover_image'],
                    'cover_thumb' => $coverData['cover_thumb'],
                    'cover_blur' => $coverData['cover_blur'],
                    'sample_pdf' => $samplePdf,
                    'is_pustak_sansar_original' => $isOriginal,
                    'is_bestseller' => $isBestseller,
                    'is_featured' => $idx < 12,
                    'is_book_of_month' => $isBookOfMonth,
                    'is_upcoming' => $isUpcoming,
                    'preorder_release_date' => $isUpcoming ? now()->addDays(25)->toDateString() : null,
                    'status' => $isUpcoming ? 'upcoming' : 'published',
                    'rating_avg' => round(4.1 + (($idx % 9) * 0.1), 2),
                    'rating_count' => 3 + ($idx % 18),
                    'sales_count' => $isBestseller ? 180 + ($idx * 7) : 25 + ($idx * 3),
                    'meta_title' => "{$titleEn} ({$titleNe}) | Pustak Sansar",
                    'meta_description' => "Buy {$titleEn} by {$author->name_en} online in Nepal at Pustak Sansar with nationwide delivery.",
                ]
            );

            $book->authors()->sync([$author->id => ['role' => 'author', 'sort_order' => 0]]);
            $catIds = [$categories[$catSlug]->id];
            if ($catSlug === 'translations') {
                $book->translators()->sync([$translators[$idx % $translators->count()]->id]);
            }
            $book->categories()->sync($catIds);

            $salePrice = $idx % 3 === 0 ? round($price * 0.85) : null;
            $lowStock = ($idx % 14 === 0) ? 2 : 15 + ($idx % 35);

            BookFormat::updateOrCreate(
                ['book_id' => $book->id, 'format' => 'paperback'],
                [
                    'sku' => sprintf('PS-PB-%04d', $idx + 1),
                    'price' => $price,
                    'sale_price' => $salePrice,
                    'stock' => $isUpcoming ? 0 : $lowStock,
                    'low_stock_threshold' => 5,
                    'weight_grams' => 320,
                    'is_active' => true,
                ]
            );

            if ($idx % 2 === 0) {
                BookFormat::updateOrCreate(
                    ['book_id' => $book->id, 'format' => 'hardcover'],
                    [
                        'sku' => sprintf('PS-HC-%04d', $idx + 1),
                        'price' => $price + 250,
                        'sale_price' => $salePrice ? $salePrice + 220 : null,
                        'stock' => $isUpcoming ? 0 : 8 + ($idx % 12),
                        'low_stock_threshold' => 4,
                        'weight_grams' => 520,
                        'is_active' => true,
                    ]
                );
            }

            if ($idx % 3 !== 2) {
                BookFormat::updateOrCreate(
                    ['book_id' => $book->id, 'format' => 'ebook'],
                    [
                        'sku' => sprintf('PS-EB-%04d', $idx + 1),
                        'price' => round($price * 0.55),
                        'sale_price' => null,
                        'stock' => 9999,
                        'low_stock_threshold' => 0,
                        'weight_grams' => 0,
                        'ebook_file' => 'ebooks/pustak-sansar-digital-edition.pdf',
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
