<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookFormat;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class RealNewReleasesSeeder extends Seeder
{
    public function run(): void
    {
        $samplePdf = AssetGenerator::ensureSamplePdf();
        $categories = Category::all()->keyBy('slug');
        $ownPublisher = Publisher::where('slug', 'pustak-sansar-publication')->first() ?? Publisher::first();
        $sajhaPublisher = Publisher::where('slug', 'sajha-prakashan')->first() ?? $ownPublisher;

        // Clear homepage flags from generic placeholder items so homepage sections feature real Nepali books & authors
        Author::query()->update(['is_featured' => false]);
        Book::query()->update([
            'is_book_of_month' => false,
            'is_upcoming' => false,
            'is_bestseller' => false,
            'is_pustak_sansar_original' => false,
        ]);

        $books = [
            // === 1. NEW RELEASES (8 books: most recent published_at, top 7 also bestsellers) ===
            [
                'slug' => 'seto-dharti',
                'title_ne' => 'सेतो धरती',
                'title_en' => 'Seto Dharti',
                'subtitle_ne' => 'मदन पुरस्कार विजेता कालजयी उपन्यास',
                'subtitle_en' => 'Madan Puraskar Winning Nepali Classic',
                'author_ne' => 'अमर न्यौपाने',
                'author_en' => 'Amar Neupane',
                'author_slug' => 'amar-neupane',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8542-1-4',
                'pages' => 388,
                'year_bs' => 2068,
                'year_ad' => 2012,
                'price' => 595,
                'sale_price' => 525,
                'description_ne' => 'बालविधवा ताराको जीवनसंघर्ष, सामाजिक यथार्थ र मानवीय संवेदनालाई अत्यन्त मार्मिक रूपमा प्रस्तुत गरिएको मदन पुरस्कार प्राप्त नेपाली उपन्यास।',
                'description_en' => 'A deeply moving Madan Puraskar-winning novel chronicling Tara’s lifelong journey from child widowhood in rural Nepal to quiet spiritual resilience.',
                'original' => false,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => true,
                'sales_count' => 980,
                'minutes_ago' => 5,
                'palette' => ['#1E3A5F', '#C8302B', '#FCF9F0'],
                'motif' => 'temple',
            ],
            [
                'slug' => 'karnali-blues',
                'title_ne' => 'कर्णाली ब्लुज',
                'title_en' => 'Karnali Blues',
                'subtitle_ne' => 'बाबु र छोराको सम्बन्धको जीवन्त कथा',
                'subtitle_en' => 'A Beloved Coming-of-Age Novel from Western Nepal',
                'author_ne' => 'बुद्धिसागर',
                'author_en' => 'Buddhi Sagar',
                'author_slug' => 'buddhi-sagar',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8287-4-1',
                'pages' => 412,
                'year_bs' => 2067,
                'year_ad' => 2010,
                'price' => 625,
                'sale_price' => 549,
                'description_ne' => 'मध्यपश्चिम र सुदूरपश्चिम नेपालको परिवेशमा हुर्किएको एक किशोर र उसका पिताको भावनात्मक यात्रालाई जीवन्त भाषामा उनेको लोकप्रिय उपन्यास।',
                'description_en' => 'A vivid portrait of boyhood, memory, and the unspoken bond between father and son across the towns and river valleys of far-western Nepal.',
                'original' => false,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => true,
                'book_of_month' => true,
                'sales_count' => 950,
                'minutes_ago' => 10,
                'palette' => ['#0B3560', '#B8893B', '#FCF9F0'],
                'motif' => 'river',
            ],
            [
                'slug' => 'palpasa-cafe',
                'title_ne' => 'पल्पसा क्याफे',
                'title_en' => 'Palpasa Café',
                'subtitle_ne' => 'मदन पुरस्कार सम्मानित समकालीन उपन्यास',
                'subtitle_en' => 'Madan Puraskar Winning Contemporary Novel',
                'author_ne' => 'नारायण वाग्ले',
                'author_en' => 'Narayan Wagle',
                'author_slug' => 'narayan-wagle',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9994-6900-1-5',
                'pages' => 294,
                'year_bs' => 2062,
                'year_ad' => 2005,
                'price' => 550,
                'sale_price' => null,
                'description_ne' => 'एक चित्रकार दृश्यको प्रेम, कला र द्वन्द्वकालको नेपालको यथार्थलाई संवेदनशील ढङ्गले चित्रण गरिएको ऐतिहासिक नेपाली उपन्यास।',
                'description_en' => 'Through the eyes of artist Drishya, Palpasa Café captures love, art, and everyday courage during Nepal’s years of upheaval.',
                'original' => false,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => true,
                'sales_count' => 910,
                'minutes_ago' => 15,
                'palette' => ['#5C2018', '#C8302B', '#FCF9F0'],
                'motif' => 'hills',
            ],
            [
                'slug' => 'muna-madan',
                'title_ne' => 'मुनामदन',
                'title_en' => 'Muna Madan',
                'subtitle_ne' => 'महाकवि लक्ष्मीप्रसाद देवकोटाको कालजयी खण्डकाव्य',
                'subtitle_en' => 'The Immortal Nepali Epic Poem in Jhyaure Meter',
                'author_ne' => 'महाकवि लक्ष्मीप्रसाद देवकोटा',
                'author_en' => 'Laxmi Prasad Devkota',
                'author_slug' => 'laxmi-prasad-devkota',
                'category' => 'poetry',
                'publisher' => $sajhaPublisher,
                'isbn' => '978-9937-2001-2-7',
                'pages' => 96,
                'year_bs' => 1993,
                'year_ad' => 1936,
                'price' => 250,
                'sale_price' => 210,
                'description_ne' => 'मुना र मदनको निस्वार्थ प्रेम, ल्हासाको यात्रा र मानवतावादको सन्देश बोकेको नेपाली साहित्यकै सर्वाधिक लोकप्रिय झ्याउरे खण्डकाव्य।',
                'description_en' => 'Nepal’s most cherished poetic classic telling the bittersweet tale of Muna and Madan, celebrating humanity over wealth.',
                'original' => false,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => true,
                'sales_count' => 890,
                'minutes_ago' => 20,
                'palette' => ['#0B3560', '#B8893B', '#FCF9F0'],
                'motif' => 'peaks',
            ],
            [
                'slug' => 'shirishko-phool',
                'title_ne' => 'शिरीषको फूल',
                'title_en' => 'Shirishko Phool (The Blue Mimosa)',
                'subtitle_ne' => 'नेपाली आधुनिक उपन्यासको कोशेढुङ्गा',
                'subtitle_en' => 'Milestone Modernist Novel of Nepali Literature',
                'author_ne' => 'पारिजात',
                'author_en' => 'Parijat',
                'author_slug' => 'parijat',
                'category' => 'novels',
                'publisher' => $sajhaPublisher,
                'isbn' => '978-9937-2010-4-9',
                'pages' => 148,
                'year_bs' => 2022,
                'year_ad' => 1965,
                'price' => 350,
                'sale_price' => null,
                'description_ne' => 'सकम्बरी र सुयोगवीरको जटिल मनोवैज्ञानिक सम्बन्धमार्फत अस्तित्ववाद र युद्धोत्तर शून्यताको गहिरो अन्वेषण गर्ने मदन पुरस्कार प्राप्त कृति।',
                'description_en' => 'Parijat’s landmark existentialist novel exploring memory, wartime guilt, and Sakambari’s fierce detachment beneath blooming mimosa trees.',
                'original' => false,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => true,
                'sales_count' => 860,
                'minutes_ago' => 25,
                'palette' => ['#1B264F', '#C4B5FD', '#FCF9F0'],
                'motif' => 'blossom',
            ],
            [
                'slug' => 'radha',
                'title_ne' => 'राधा',
                'title_en' => 'Radha',
                'subtitle_ne' => 'लीला लेखन र मिथकको आधुनिक पुनर्पाठ',
                'subtitle_en' => 'Madan Puraskar Winning Mythological Reimagining',
                'author_ne' => 'कृष्ण धरावासी',
                'author_en' => 'Krishna Dharabasi',
                'author_slug' => 'krishna-dharabasi',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8041-8-2',
                'pages' => 316,
                'year_bs' => 2062,
                'year_ad' => 2005,
                'price' => 540,
                'sale_price' => 475,
                'description_ne' => 'राधाको दृष्टिकोणबाट महाभारत र प्रेमको दार्शनिक अर्थ खोज्ने उत्तरआधुनिक नेपाली उपन्यास।',
                'description_en' => 'A lyrical retelling from Radha’s perspective that reimagines classical myth through philosophy, longing, and inner awakening.',
                'original' => false,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 720,
                'minutes_ago' => 30,
                'palette' => ['#0E2447', '#B8893B', '#FCF9F0'],
                'motif' => 'lotus',
            ],
            [
                'slug' => 'summer-love',
                'title_ne' => 'समर लभ',
                'title_en' => 'Summer Love',
                'subtitle_ne' => 'युवा पुस्ताको सर्वाधिक चर्चित प्रेम उपन्यास',
                'subtitle_en' => 'Nepal’s Best-Loved Contemporary Romance Novel',
                'author_ne' => 'सुबिन भट्टराई',
                'author_en' => 'Subin Bhattarai',
                'author_slug' => 'subin-bhattarai',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8661-3-2',
                'pages' => 284,
                'year_bs' => 2069,
                'year_ad' => 2012,
                'price' => 450,
                'sale_price' => 395,
                'description_ne' => 'अतित र सायाको विश्वविद्यालय जीवन, प्रेम, दूरी र समयको परीक्षामा आधारित नेपाली युवा पुस्ताको सर्वाधिक लोकप्रिय उपन्यास।',
                'description_en' => 'A tender story of university friendship, young love, and distance between Atit and Saaya across Kathmandu and Europe.',
                'original' => false,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 840,
                'minutes_ago' => 35,
                'palette' => ['#C8302B', '#FCF9F0', '#0B3560'],
                'motif' => 'umbrella',
            ],
            [
                'slug' => 'antarmanko-yatra',
                'title_ne' => 'अन्तर्मनको यात्रा',
                'title_en' => 'Antarmanko Yatra',
                'subtitle_ne' => 'मदन पुरस्कार प्राप्त आत्मसंस्मरण',
                'subtitle_en' => 'Madan Puraskar Winning Memoir of Courage',
                'author_ne' => 'जगदीश घिमिरे',
                'author_en' => 'Jagadish Ghimire',
                'author_slug' => 'jagadish-ghimire',
                'category' => 'biography',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8011-0-5',
                'pages' => 304,
                'year_bs' => 2064,
                'year_ad' => 2007,
                'price' => 520,
                'sale_price' => null,
                'description_ne' => 'सामाजिक अभियन्ता र साहित्यकार जगदीश घिमिरेको जीवन, रामेछापको समाज र रोगसँगको आत्मिक सङ्घर्ष समेटिएको प्रेरक संस्मरण।',
                'description_en' => 'An unforgettable memoir of social activism in Ramechhap, literary devotion, and facing illness with serene clarity.',
                'original' => false,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => true,
                'sales_count' => 810,
                'minutes_ago' => 40,
                'palette' => ['#4A192C', '#D97736', '#FCF9F0'],
                'motif' => 'lamp',
            ],

            // === 2. EXTRA BESTSELLER + PUSTAK SANSAR ORIGINALS (8 real Nepali books) ===
            [
                'slug' => 'china-harayeko-manchhe',
                'title_ne' => 'चिना हराएको मान्छे',
                'title_en' => 'China Harayeko Manchhe',
                'subtitle_ne' => 'लोकप्रिय हास्यव्यङ्ग्य कलाकारको आत्मसंस्मरण',
                'subtitle_en' => 'Heartwarming Autobiography of Hari Bansha Acharya',
                'author_ne' => 'हरिवंश आचार्य',
                'author_en' => 'Hari Bansha Acharya',
                'author_slug' => 'hari-bansha-acharya',
                'category' => 'biography',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8700-1-6',
                'pages' => 320,
                'year_bs' => 2070,
                'year_ad' => 2013,
                'price' => 575,
                'sale_price' => 495,
                'description_ne' => 'नेपाली रङ्गमञ्च र चलचित्रका लोकप्रिय कलाकार हरिवंश आचार्यको बाल्यकाल, सङ्घर्ष र जीवनदर्शन समेटिएको चर्चित पुस्तक।',
                'description_en' => 'Beloved actor and satirist Hari Bansha Acharya shares candid stories of struggle, laughter, and resilience across modern Nepal.',
                'original' => true,
                'bestseller' => true,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 795,
                'minutes_ago' => 120,
                'palette' => ['#1C3B57', '#D97736', '#FCF9F0'],
                'motif' => 'sun',
            ],
            [
                'slug' => 'pagal-basti',
                'title_ne' => 'पागल बस्ती',
                'title_en' => 'Pagal Basti',
                'subtitle_ne' => 'मदन पुरस्कार प्राप्त दार्शनिक उपन्यास',
                'subtitle_en' => 'Madan Puraskar Winning Philosophical Novel',
                'author_ne' => 'सरुभक्त',
                'author_en' => 'Saru Bhakta',
                'author_slug' => 'saru-bhakta',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-2022-5-1',
                'pages' => 260,
                'year_bs' => 2048,
                'year_ad' => 1991,
                'price' => 480,
                'sale_price' => null,
                'description_ne' => 'पोखरा र गण्डकी क्षेत्रको अद्भुत कल्पनाशील गाउँमार्फत मानव अहङ्कार, प्रेम र विरक्तिको गहिरो दार्शनिक चित्रण।',
                'description_en' => 'Set in a secluded Himalayan settlement above Pokhara, Pagal Basti explores obsession, enlightenment, and human frailty.',
                'original' => true,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 640,
                'minutes_ago' => 130,
                'palette' => ['#2D3250', '#B8893B', '#FCF9F0'],
                'motif' => 'peaks',
            ],
            [
                'slug' => 'sumnima',
                'title_ne' => 'सुम्निमा',
                'title_en' => 'Sumnima',
                'subtitle_ne' => 'कोशी किनारको सांस्कृतिक र मनोवैज्ञानिक आख्यान',
                'subtitle_en' => 'B.P. Koirala’s Classic Cultural Novel',
                'author_ne' => 'विश्वेश्वरप्रसाद कोइराला',
                'author_en' => 'B.P. Koirala',
                'author_slug' => 'bp-koirala',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-2031-8-0',
                'pages' => 176,
                'year_bs' => 2027,
                'year_ad' => 1970,
                'price' => 390,
                'sale_price' => 340,
                'description_ne' => 'किराँत र आर्य संस्कृति, प्रकृति र तपस्याको द्वन्द्वलाई सूक्ष्म मनोविज्ञानका साथ प्रस्तुत गरिएको बी.पी. कोइरालाको प्रसिद्ध उपन्यास।',
                'description_en' => 'Along the banks of the Koshi River, B.P. Koirala examines harmony with nature, desire, and spiritual austerity.',
                'original' => true,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 680,
                'minutes_ago' => 140,
                'palette' => ['#16423C', '#B8893B', '#FCF9F0'],
                'motif' => 'river',
            ],
            [
                'slug' => 'firfire',
                'title_ne' => 'फिरफिरे',
                'title_en' => 'Firfire',
                'subtitle_ne' => 'मित्रता र गाउँले जीवनको आत्मीय उपन्यास',
                'subtitle_en' => 'A Story of Friendship and Village Dreams',
                'author_ne' => 'बुद्धिसागर',
                'author_en' => 'Buddhi Sagar',
                'author_slug' => 'buddhi-sagar',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8990-2-9',
                'pages' => 456,
                'year_bs' => 2072,
                'year_ad' => 2016,
                'price' => 650,
                'sale_price' => 580,
                'description_ne' => 'पवन र बसन्तको बाल्यकालको मित्रता, अन्धविश्वास र तराई–पहाडको जीवनकथा समेटिएको बहुचर्चित नेपाली उपन्यास।',
                'description_en' => 'Following childhood friends Pawan and Basanta, Firfire captures wonder, superstition, and devotion in rural Nepal.',
                'original' => true,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => true,
                'sales_count' => 710,
                'minutes_ago' => 150,
                'palette' => ['#0B3560', '#C8302B', '#FCF9F0'],
                'motif' => 'hills',
            ],
            [
                'slug' => 'jiwan-kada-ki-phool',
                'title_ne' => 'जीवन काँडा कि फूल',
                'title_en' => 'Jiwan Kada Ki Phool',
                'subtitle_ne' => 'मदन पुरस्कार प्राप्त प्रेरक आत्मकथा',
                'subtitle_en' => 'Madan Puraskar Winning Inspiring Autobiography',
                'author_ne' => 'झमक घिमिरे',
                'author_en' => 'Jhamak Ghimire',
                'author_slug' => 'jhamak-ghimire',
                'category' => 'biography',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8210-1-8',
                'pages' => 240,
                'year_bs' => 2067,
                'year_ad' => 2010,
                'price' => 440,
                'sale_price' => 385,
                'description_ne' => 'धनकुटाको कचिडे गाउँमा जन्मिएर खुट्टाले लेख्दै नेपाली साहित्यमा शिखर चुम्ने झमक घिमिरेको अदम्य साहसको गाथा।',
                'description_en' => 'Jhamak Ghimire’s extraordinary autobiography of overcoming cerebral palsy in Dhankuta to win Nepal’s highest literary honor.',
                'original' => true,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 760,
                'minutes_ago' => 160,
                'palette' => ['#4A192C', '#B8893B', '#FCF9F0'],
                'motif' => 'blossom',
            ],
            [
                'slug' => 'phoolko-aankhama',
                'title_ne' => 'फूलको आँखामा',
                'title_en' => 'Phoolko Aankhama',
                'subtitle_ne' => 'आनी छोइङ डोल्माको आत्मकथात्मक कृति',
                'subtitle_en' => 'Memoir of the Singing Nun of Nepal',
                'author_ne' => 'आनी छोइङ डोल्मा',
                'author_en' => 'Ani Choying Drolma',
                'author_slug' => 'ani-choying-drolma',
                'category' => 'religion-philosophy',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-8190-6-0',
                'pages' => 272,
                'year_bs' => 2066,
                'year_ad' => 2009,
                'price' => 510,
                'sale_price' => null,
                'description_ne' => 'नागी गुम्बादेखि विश्व संगीत मञ्चसम्मको करुणा, साधना र सेवाको प्रेरणादायी जीवनयात्रा।',
                'description_en' => 'From Nagi Gompa above Kathmandu to global stages, Ani Choying Drolma reflects on compassion, song, and inner freedom.',
                'original' => true,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 690,
                'minutes_ago' => 170,
                'palette' => ['#5C2018', '#B8893B', '#FCF9F0'],
                'motif' => 'lotus',
            ],
            [
                'slug' => 'ghumne-mechmathi-andho-manchhe',
                'title_ne' => 'घुम्ने मेचमाथि अन्धो मान्छे',
                'title_en' => 'Ghumne Mechmathi Andho Manchhe',
                'subtitle_ne' => 'भूपि शेरचनको कालजयी कविता संग्रह',
                'subtitle_en' => 'Landmark Nepali Modern Poetry Collection',
                'author_ne' => 'भूपि शेरचन',
                'author_en' => 'Bhupi Sherchan',
                'author_slug' => 'bhupi-sherchan',
                'category' => 'poetry',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-2009-3-6',
                'pages' => 136,
                'year_bs' => 2026,
                'year_ad' => 1969,
                'price' => 310,
                'sale_price' => 275,
                'description_ne' => '‘हामी’, ‘मैनबत्तीको शिखा’ र ‘हो ची मिन्हलाई चिठी’ जस्ता सशक्त कविताहरू समेटिएको मदन पुरस्कार प्राप्त संग्रह।',
                'description_en' => 'Bhupi Sherchan’s razor-sharp, deeply humane poetry capturing modern Kathmandu, irony, and social awakening.',
                'original' => true,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 620,
                'minutes_ago' => 180,
                'palette' => ['#1A1F2B', '#C8302B', '#FCF9F0'],
                'motif' => 'lamp',
            ],
            [
                'slug' => 'ek-chihan',
                'title_ne' => 'एक चिहान',
                'title_en' => 'Ek Chihan',
                'subtitle_ne' => 'नेपाली सामाजिक यथार्थवादी उपन्यास',
                'subtitle_en' => 'Classic Social Realist Novel of Kathmandu Valley',
                'author_ne' => 'हृदयचन्द्र सिंह प्रधान',
                'author_en' => 'Hridaya Chandra Singh Pradhan',
                'author_slug' => 'hridaya-chandra-singh-pradhan',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-2015-9-9',
                'pages' => 192,
                'year_bs' => 2017,
                'year_ad' => 1960,
                'price' => 340,
                'sale_price' => null,
                'description_ne' => 'शिवनारायणको किसान परिवारको माध्यमबाट सामाजिक रुढीवादविरुद्ध प्रगतिशील चेतना जगाउने नेपाली साहित्यको महत्त्वपूर्ण कृति।',
                'description_en' => 'A compassionate social realist classic portraying dignity, labor, and progressive reform in Kathmandu’s farming communities.',
                'original' => true,
                'bestseller' => false,
                'upcoming' => false,
                'featured_author' => false,
                'sales_count' => 590,
                'minutes_ago' => 190,
                'palette' => ['#16423C', '#C8302B', '#FCF9F0'],
                'motif' => 'temple',
            ],

            // === 3. UPCOMING BOOKS (PRE-ORDER, 4 real Nepali collector editions) ===
            [
                'slug' => 'basain-collector-edition',
                'title_ne' => 'बसाइँ (विशेष संस्करण)',
                'title_en' => 'Basain (Collector’s Edition)',
                'subtitle_ne' => 'पहाडबाट मधेस झर्ने धनेको अमर कथा',
                'subtitle_en' => 'Upcoming Illustrated Hardcover Collector’s Reprint',
                'author_ne' => 'लीलबहादुर क्षेत्री',
                'author_en' => 'Lil Bahadur Chhetri',
                'author_slug' => 'lil-bahadur-chhetri',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-9001-1-2',
                'pages' => 164,
                'year_bs' => 2083,
                'year_ad' => 2026,
                'price' => 495,
                'sale_price' => 440,
                'description_ne' => 'पहाडी जनजीवन र बसाइँसराइको पीडालाई अमर बनाउने लीलबहादुर क्षेत्रीको कालजयी उपन्यासको सचित्र संग्राहक संस्करण।',
                'description_en' => 'A new illustrated collector’s edition of Lil Bahadur Chhetri’s timeless Nepali novel on hill-to-plain migration.',
                'original' => false,
                'bestseller' => false,
                'upcoming' => true,
                'featured_author' => false,
                'sales_count' => 210,
                'minutes_ago' => 300,
                'preorder_days' => 12,
                'palette' => ['#0B3560', '#D97736', '#FCF9F0'],
                'motif' => 'hills',
            ],
            [
                'slug' => 'gauri-centenary-edition',
                'title_ne' => 'गौरी (शताब्दी संस्करण)',
                'title_en' => 'Gauri (Centenary Edition)',
                'subtitle_ne' => 'राष्ट्रकवि माधवप्रसाद घिमिरेको अमर शोककाव्य',
                'subtitle_en' => 'Rashtrakavi Madhav Prasad Ghimire’s Elegiac Classic',
                'author_ne' => 'राष्ट्रकवि माधवप्रसाद घिमिरे',
                'author_en' => 'Madhav Prasad Ghimire',
                'author_slug' => 'madhav-prasad-ghimire',
                'category' => 'poetry',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-9002-2-8',
                'pages' => 112,
                'year_bs' => 2083,
                'year_ad' => 2026,
                'price' => 395,
                'sale_price' => null,
                'description_ne' => 'प्रेम, वियोग र लमजुङका पाखापखेराको संगीत गुञ्जिने राष्ट्रकवि माधवप्रसाद घिमिरेको अमर शोककाव्यको विशेष संस्करण।',
                'description_en' => 'Special commemorative edition of Rashtrakavi Madhav Prasad Ghimire’s tender elegy steeped in the hills of Lamjung.',
                'original' => false,
                'bestseller' => false,
                'upcoming' => true,
                'featured_author' => false,
                'sales_count' => 185,
                'minutes_ago' => 310,
                'preorder_days' => 18,
                'palette' => ['#1E3A5F', '#B8893B', '#FCF9F0'],
                'motif' => 'peaks',
            ],
            [
                'slug' => 'ular-special-edition',
                'title_ne' => 'उलार (नयाँ संस्करण)',
                'title_en' => 'Ular (Special Print Edition)',
                'subtitle_ne' => 'नेपालगन्जका टाँगा चालक प्रेमनारायणको कथा',
                'subtitle_en' => 'Nayan Raj Pandey’s Acclaimed Novel of Nepalgunj',
                'author_ne' => 'नयनराज पाण्डे',
                'author_en' => 'Nayan Raj Pandey',
                'author_slug' => 'nayan-raj-pandey',
                'category' => 'novels',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-9003-3-4',
                'pages' => 210,
                'year_bs' => 2083,
                'year_ad' => 2026,
                'price' => 460,
                'sale_price' => 410,
                'description_ne' => 'सीमान्तकृत आवाज, राजनीति र जीवनसंघर्षलाई व्यङ्ग्य र संवेदनाका साथ उतार्ने नयनराज पाण्डेको चर्चित उपन्यास।',
                'description_en' => 'Nayan Raj Pandey’s biting, compassionate portrait of tanga driver Premnarayan navigating survival and power in Nepalgunj.',
                'original' => false,
                'bestseller' => false,
                'upcoming' => true,
                'featured_author' => false,
                'sales_count' => 160,
                'minutes_ago' => 320,
                'preorder_days' => 24,
                'palette' => ['#5C2018', '#B8893B', '#FCF9F0'],
                'motif' => 'sun',
            ],
            [
                'slug' => 'khushi-annotated-edition',
                'title_ne' => 'खुसी (विशेष संस्करण)',
                'title_en' => 'Khushi (Anniversary Edition)',
                'subtitle_ne' => 'मदन पुरस्कार सम्मानित आत्मपरक निबन्धसंग्रह',
                'subtitle_en' => 'Vijay Kumar’s Madan Puraskar Winning Reflections',
                'author_ne' => 'विजय कुमार पाण्डे',
                'author_en' => 'Vijay Kumar Pandey',
                'author_slug' => 'vijay-kumar-pandey',
                'category' => 'essays',
                'publisher' => $ownPublisher,
                'isbn' => '978-9937-9004-4-0',
                'pages' => 332,
                'year_bs' => 2083,
                'year_ad' => 2026,
                'price' => 590,
                'sale_price' => null,
                'description_ne' => 'सफलता, पत्रकारिता र आन्तरिक सन्तुष्टिको अर्थ खोज्ने विजय कुमारको सर्वाधिक पठित निबन्ध तथा संस्मरण पुस्तक।',
                'description_en' => 'Anniversary edition of Vijay Kumar’s candid reflections on journalism, ambition, and discovering lasting contentment.',
                'original' => false,
                'bestseller' => false,
                'upcoming' => true,
                'featured_author' => false,
                'sales_count' => 195,
                'minutes_ago' => 330,
                'preorder_days' => 30,
                'palette' => ['#0B3560', '#C8302B', '#FCF9F0'],
                'motif' => 'sun',
            ],
        ];

        foreach ($books as $idx => $item) {
            $authorAvatar = AssetGenerator::makeAuthorAvatar($item['author_slug'], $item['author_en'], $idx);
            $author = Author::updateOrCreate(
                ['slug' => $item['author_slug']],
                [
                    'name_ne' => $item['author_ne'],
                    'name_en' => $item['author_en'],
                    'bio_ne' => "{$item['author_ne']} नेपाली साहित्यका प्रख्यात तथा पाठकप्रिय स्रष्टा हुन्।",
                    'bio_en' => "{$item['author_en']} is one of Nepal’s most celebrated literary figures, widely read across generations.",
                    'photo' => $authorAvatar,
                    'is_featured' => (bool) ($item['featured_author'] ?? false),
                ]
            );

            $coverMeta = $this->prepareCoverForBook(
                $item['slug'],
                $item['title_en'],
                $item['author_en'],
                $item['palette'],
                $item['motif']
            );

            $isUpcoming = (bool) ($item['upcoming'] ?? false);

            $book = Book::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title_ne' => $item['title_ne'],
                    'title_en' => $item['title_en'],
                    'subtitle_ne' => $item['subtitle_ne'],
                    'subtitle_en' => $item['subtitle_en'],
                    'description_ne' => $item['description_ne'],
                    'description_en' => $item['description_en'],
                    'isbn' => $item['isbn'],
                    'publisher_id' => $item['publisher']?->id,
                    'language' => 'Nepali',
                    'pages' => $item['pages'],
                    'edition' => $isUpcoming ? 'Upcoming Collector Edition' : 'Collector Literary Edition',
                    'publication_year_bs' => $item['year_bs'],
                    'publication_year_ad' => $item['year_ad'],
                    'published_at' => $isUpcoming ? now()->addDays($item['preorder_days'] ?? 15) : now()->subMinutes($item['minutes_ago']),
                    'cover_image' => $coverMeta['cover_image'],
                    'cover_thumb' => $coverMeta['cover_thumb'],
                    'cover_blur' => $coverMeta['cover_blur'],
                    'sample_pdf' => $samplePdf,
                    'is_pustak_sansar_original' => (bool) ($item['original'] ?? false),
                    'is_bestseller' => (bool) ($item['bestseller'] ?? false),
                    'is_featured' => true,
                    'is_book_of_month' => (bool) ($item['book_of_month'] ?? false),
                    'is_upcoming' => $isUpcoming,
                    'preorder_release_date' => $isUpcoming ? now()->addDays($item['preorder_days'] ?? 15)->toDateString() : null,
                    'status' => $isUpcoming ? 'upcoming' : 'published',
                    'rating_avg' => 4.85,
                    'rating_count' => 24 + ($idx * 4),
                    'sales_count' => $item['sales_count'],
                    'meta_title' => "{$item['title_en']} ({$item['title_ne']}) — Pustak Sansar",
                    'meta_description' => $item['description_en'],
                ]
            );

            $book->authors()->sync([$author->id => ['role' => 'author', 'sort_order' => 0]]);
            if ($cat = ($categories[$item['category']] ?? null)) {
                $book->categories()->sync([$cat->id]);
            }

            BookFormat::updateOrCreate(
                ['book_id' => $book->id, 'format' => 'paperback'],
                [
                    'sku' => 'PS-REAL-PB-' . ($idx + 1),
                    'price' => $item['price'],
                    'sale_price' => $item['sale_price'],
                    'stock' => $isUpcoming ? 0 : 45,
                    'low_stock_threshold' => 5,
                    'weight_grams' => 350,
                    'is_active' => true,
                ]
            );

            BookFormat::updateOrCreate(
                ['book_id' => $book->id, 'format' => 'hardcover'],
                [
                    'sku' => 'PS-REAL-HC-' . ($idx + 1),
                    'price' => $item['price'] + 260,
                    'sale_price' => $item['sale_price'] ? $item['sale_price'] + 220 : null,
                    'stock' => $isUpcoming ? 0 : 20,
                    'low_stock_threshold' => 4,
                    'weight_grams' => 520,
                    'is_active' => true,
                ]
            );

            BookFormat::updateOrCreate(
                ['book_id' => $book->id, 'format' => 'ebook'],
                [
                    'sku' => 'PS-REAL-EB-' . ($idx + 1),
                    'price' => round($item['price'] * 0.55),
                    'sale_price' => null,
                    'stock' => 9999,
                    'low_stock_threshold' => 0,
                    'weight_grams' => 0,
                    'ebook_file' => 'ebooks/pustak-sansar-digital-edition.pdf',
                    'is_active' => true,
                ]
            );
        }

        Cache::flush();
    }

    private function prepareCoverForBook(string $slug, string $titleEn, string $authorEn, array $palette, string $motif): array
    {
        $sourceJpg = database_path("seeders/assets/covers/{$slug}.jpg");
        $webpRel = "books/covers/{$slug}.webp";
        $thumbRel = "books/covers/thumbs/{$slug}.webp";

        if (file_exists($sourceJpg) && extension_loaded('gd')) {
            $im = imagecreatefromjpeg($sourceJpg);
            $full = imagescale($im, 600);
            ob_start();
            imagewebp($full, null, 86);
            Storage::disk('public')->put($webpRel, (string) ob_get_clean());

            $thumb = imagescale($im, 320);
            ob_start();
            imagewebp($thumb, null, 80);
            Storage::disk('public')->put($thumbRel, (string) ob_get_clean());

            $blur = imagescale($im, 20, 30);
            ob_start();
            imagewebp($blur, null, 45);
            $blurUri = 'data:image/webp;base64,' . base64_encode((string) ob_get_clean());

            imagedestroy($im);
            imagedestroy($full);
            imagedestroy($thumb);
            imagedestroy($blur);

            return [
                'cover_image' => $webpRel,
                'cover_thumb' => $thumbRel,
                'cover_blur' => $blurUri,
            ];
        }

        $svgRel = "books/covers/{$slug}.svg";
        $svg = $this->renderThematicSvgCover($slug, $titleEn, $authorEn, $palette, $motif);
        Storage::disk('public')->put($svgRel, $svg);

        return [
            'cover_image' => $svgRel,
            'cover_thumb' => $svgRel,
            'cover_blur' => null,
        ];
    }

    private function renderThematicSvgCover(string $slug, string $titleEn, string $authorEn, array $palette, string $motif): string
    {
        [$c1, $c2, $cream] = $palette;
        $t = htmlspecialchars(mb_strtoupper(preg_replace('/\s*\(.*\)$/', '', $titleEn)), ENT_QUOTES, 'UTF-8');
        $a = htmlspecialchars($authorEn, ENT_QUOTES, 'UTF-8');
        $gradId = 'g_' . preg_replace('/[^a-z0-9]/', '', $slug);

        // Word-wrap title into 1-2 lines so long Nepali book titles fit cleanly
        $words = explode(' ', $t);
        $line1 = '';
        $line2 = '';
        foreach ($words as $w) {
            if (mb_strlen($line1 . ' ' . $w) <= 16) {
                $line1 = trim($line1 . ' ' . $w);
            } else {
                $line2 = trim($line2 . ' ' . $w);
            }
        }

        $titleText = $line2 !== ''
            ? "<text x=\"200\" y=\"374\" text-anchor=\"middle\" font-family=\"Georgia, serif\" font-size=\"26\" font-weight=\"700\" fill=\"{$cream}\">{$line1}</text><text x=\"200\" y=\"408\" text-anchor=\"middle\" font-family=\"Georgia, serif\" font-size=\"26\" font-weight=\"700\" fill=\"{$cream}\">{$line2}</text>"
            : "<text x=\"200\" y=\"392\" text-anchor=\"middle\" font-family=\"Georgia, serif\" font-size=\"30\" font-weight=\"700\" fill=\"{$cream}\">{$line1}</text>";

        $artwork = match ($motif) {
            'river' => "<path d=\"M20 285 Q120 225 220 265 T380 245 L380 315 L20 315 Z\" fill=\"{$c2}\" opacity=\"0.35\"/><path d=\"M20 265 Q140 245 240 278 T380 270\" stroke=\"{$cream}\" stroke-width=\"2.5\" fill=\"none\" opacity=\"0.75\"/><circle cx=\"295\" cy=\"145\" r=\"46\" fill=\"{$c2}\" opacity=\"0.85\"/>",
            'temple' => "<polygon points=\"200,115 135,190 265,190\" fill=\"{$c2}\" opacity=\"0.85\"/><polygon points=\"200,155 115,235 285,235\" fill=\"{$cream}\" opacity=\"0.85\"/><rect x=\"155\" y=\"235\" width=\"90\" height=\"55\" fill=\"{$c2}\" opacity=\"0.7\"/>",
            'blossom' => "<circle cx=\"250\" cy=\"160\" r=\"58\" fill=\"{$c2}\" opacity=\"0.28\"/><circle cx=\"150\" cy=\"190\" r=\"42\" fill=\"{$c2}\" opacity=\"0.35\"/><path d=\"M65 275 Q190 210 335 250\" stroke=\"{$cream}\" stroke-width=\"2\" fill=\"none\" opacity=\"0.6\"/><circle cx=\"160\" cy=\"210\" r=\"7\" fill=\"{$c2}\"/><circle cx=\"215\" cy=\"195\" r=\"9\" fill=\"{$cream}\" opacity=\"0.8\"/><circle cx=\"270\" cy=\"225\" r=\"6\" fill=\"{$c2}\"/>",
            'lotus' => "<circle cx=\"200\" cy=\"175\" r=\"62\" fill=\"{$c2}\" opacity=\"0.22\"/><path d=\"M200 135 C225 180 225 220 200 245 C175 220 175 180 200 135 Z\" fill=\"{$cream}\" opacity=\"0.9\"/><path d=\"M155 165 C185 185 195 220 190 245 C160 228 145 198 155 165 Z\" fill=\"{$c2}\" opacity=\"0.85\"/><path d=\"M245 165 C215 185 205 220 210 245 C240 228 255 198 245 165 Z\" fill=\"{$c2}\" opacity=\"0.85\"/>",
            'umbrella' => "<circle cx=\"200\" cy=\"195\" r=\"72\" fill=\"{$c2}\" opacity=\"0.25\"/><path d=\"M115 245 C140 190 210 190 235 245 Z\" fill=\"{$c2}\" opacity=\"0.9\"/><line x1=\"175\" y1=\"245\" x2=\"175\" y2=\"295\" stroke=\"{$cream}\" stroke-width=\"3\"/><path d=\"M195 258 C215 212 275 212 295 258 Z\" fill=\"{$cream}\" opacity=\"0.9\"/><line x1=\"245\" y1=\"258\" x2=\"245\" y2=\"300\" stroke=\"{$c2}\" stroke-width=\"3\"/>",
            'lamp' => "<circle cx=\"200\" cy=\"170\" r=\"65\" fill=\"{$c2}\" opacity=\"0.25\"/><path d=\"M200 140 C216 170 214 195 200 205 C186 195 184 170 200 140 Z\" fill=\"{$c2}\"/><path d=\"M145 225 Q200 265 255 225 L235 255 L165 255 Z\" fill=\"{$cream}\" opacity=\"0.9\"/>",
            'hills' => "<circle cx=\"285\" cy=\"135\" r=\"48\" fill=\"{$c2}\" opacity=\"0.85\"/><path d=\"M24 285 Q125 205 230 255 T376 230 L376 305 L24 305 Z\" fill=\"{$cream}\" opacity=\"0.85\"/><path d=\"M24 305 Q150 250 265 285 T376 268 L376 320 L24 320 Z\" fill=\"{$c2}\" opacity=\"0.45\"/>",
            'sun' => "<circle cx=\"200\" cy=\"185\" r=\"74\" fill=\"{$c2}\" opacity=\"0.88\"/><circle cx=\"200\" cy=\"185\" r=\"94\" fill=\"none\" stroke=\"{$cream}\" stroke-width=\"1.5\" stroke-dasharray=\"6 6\" opacity=\"0.55\"/><path d=\"M70 280 L200 215 L330 280 Z\" fill=\"{$cream}\" opacity=\"0.88\"/>",
            default => "<circle cx=\"200\" cy=\"175\" r=\"64\" fill=\"{$c2}\" opacity=\"0.85\"/><path d=\"M40 290 L130 180 L195 245 L245 160 L360 290 Z\" fill=\"{$cream}\" opacity=\"0.9\"/>",
        };

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 600" width="400" height="600">
  <defs>
    <linearGradient id="{$gradId}" x1="0" y1="0" x2="0.4" y2="1">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="#0D1726"/>
    </linearGradient>
  </defs>
  <rect width="400" height="600" fill="url(#{$gradId})"/>
  {$artwork}
  <rect x="24" y="24" width="352" height="552" fill="none" stroke="{$c2}" stroke-width="2" opacity="0.85"/>
  <rect x="33" y="33" width="334" height="534" fill="none" stroke="{$cream}" stroke-width="0.7" opacity="0.35"/>
  <text x="200" y="78" text-anchor="middle" font-family="Arial, sans-serif" font-size="11" fill="{$c2}" letter-spacing="3.5">NEPALI LITERARY EDITION</text>
  {$titleText}
  <line x1="120" y1="436" x2="280" y2="436" stroke="{$c2}" stroke-width="2"/>
  <text x="200" y="472" text-anchor="middle" font-family="Georgia, serif" font-size="17" fill="{$cream}" opacity="0.92">{$a}</text>
  <text x="200" y="546" text-anchor="middle" font-family="Arial, sans-serif" font-size="11" fill="{$c2}" letter-spacing="3">PUSTAK SANSAR</text>
</svg>
SVG;
    }
}
