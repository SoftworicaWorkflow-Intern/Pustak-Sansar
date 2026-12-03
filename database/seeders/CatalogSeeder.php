<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Series;
use App\Models\Translator;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_ne' => 'उपन्यास', 'name_en' => 'Novels', 'slug' => 'novels', 'icon' => 'book-open', 'sort_order' => 1],
            ['name_ne' => 'कथा', 'name_en' => 'Short Stories', 'slug' => 'short-stories', 'icon' => 'feather', 'sort_order' => 2],
            ['name_ne' => 'कविता', 'name_en' => 'Poetry', 'slug' => 'poetry', 'icon' => 'sparkles', 'sort_order' => 3],
            ['name_ne' => 'निबन्ध', 'name_en' => 'Essays', 'slug' => 'essays', 'icon' => 'pen-tool', 'sort_order' => 4],
            ['name_ne' => 'जीवनी', 'name_en' => 'Biography', 'slug' => 'biography', 'icon' => 'user', 'sort_order' => 5],
            ['name_ne' => 'इतिहास', 'name_en' => 'History', 'slug' => 'history', 'icon' => 'landmark', 'sort_order' => 6],
            ['name_ne' => 'धर्म र दर्शन', 'name_en' => 'Religion & Philosophy', 'slug' => 'religion-philosophy', 'icon' => 'sun', 'sort_order' => 7],
            ['name_ne' => 'बालबालिका', 'name_en' => "Children's Books", 'slug' => 'childrens-books', 'icon' => 'smile', 'sort_order' => 8],
            ['name_ne' => 'शैक्षिक', 'name_en' => 'Academic', 'slug' => 'academic', 'icon' => 'graduation-cap', 'sort_order' => 9],
            ['name_ne' => 'प्रेरणादायी', 'name_en' => 'Self-Help', 'slug' => 'self-help', 'icon' => 'compass', 'sort_order' => 10],
            ['name_ne' => 'अनुवाद', 'name_en' => 'Translations', 'slug' => 'translations', 'icon' => 'globe', 'sort_order' => 11],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, [
                'description_ne' => "{$cat['name_ne']} विधाका उत्कृष्ट तथा लोकप्रिय नेपाली पुस्तकहरूको संग्रह।",
                'description_en' => "Curated collection of notable {$cat['name_en']} from Nepal and the Himalayan region.",
                'is_featured' => true,
            ]));
        }

        $publishers = [
            [
                'name_ne' => 'पुस्तक संसार प्रकाशन',
                'name_en' => 'Pustak Sansar Publication',
                'slug' => 'pustak-sansar-publication',
                'city' => 'Kathmandu',
                'website' => 'https://pustaksansar.com.np',
                'is_own_imprint' => true,
                'description_ne' => 'नेपाली साहित्य, इतिहास, दर्शन र समसामयिक लेखनको गुणस्तरीय प्रकाशन गृह।',
                'description_en' => 'Our flagship imprint dedicated to original Nepali literature, history, and thought.',
            ],
            [
                'name_ne' => 'साझा प्रकाशन',
                'name_en' => 'Sajha Prakashan',
                'slug' => 'sajha-prakashan',
                'city' => 'Lalitpur',
                'is_own_imprint' => false,
                'description_ne' => 'नेपाली साहित्यका कालजयी कृतिहरूको ऐतिहासिक प्रकाशन संस्था।',
                'description_en' => 'Historic Nepali cooperative publisher preserving classic Nepali literature.',
            ],
            [
                'name_ne' => 'हिमालयन किताब घर',
                'name_en' => 'Himalayan Kitab Ghar',
                'slug' => 'himalayan-kitab-ghar',
                'city' => 'Pokhara',
                'is_own_imprint' => false,
                'description_ne' => 'पोखरा र गण्डकी क्षेत्रका सिर्जनशील लेखकहरूको प्रकाशन मञ्च।',
                'description_en' => 'Independent literary press based in Pokhara celebrating Himalayan voices.',
            ],
            [
                'name_ne' => 'नेपाल वाङ्मय प्रतिष्ठान',
                'name_en' => 'Nepal Vangmaya Foundation',
                'slug' => 'nepal-vangmaya',
                'city' => 'Kathmandu',
                'is_own_imprint' => false,
                'description_ne' => 'अनुसन्धान, इतिहास तथा प्राज्ञिक ग्रन्थहरूको प्रकाशन।',
                'description_en' => 'Research, historiography, and scholarly publications across Nepal.',
            ],
            [
                'name_ne' => 'सगरमाथा बाल साहित्य',
                'name_en' => 'Sagarmatha Children Press',
                'slug' => 'sagarmatha-children-press',
                'city' => 'Kathmandu',
                'is_own_imprint' => false,
                'description_ne' => 'बालबालिकाका लागि सचित्र र सिर्जनात्मक कथा पुस्तकहरू।',
                'description_en' => 'Illustrated Nepali storybooks and early readers for children.',
            ],
        ];

        foreach ($publishers as $pub) {
            Publisher::updateOrCreate(['slug' => $pub['slug']], $pub);
        }

        $seriesList = [
            ['name_ne' => 'हिमाली क्लासिक शृङ्खला', 'name_en' => 'Himalayan Classics Series', 'slug' => 'himalayan-classics', 'description_ne' => 'नयाँ पुस्ताका लागि पुनः सम्पादित कालजयी नेपाली कृतिहरू।', 'description_en' => 'Timeless Nepali literary works thoughtfully re-edited for contemporary readers.'],
            ['name_ne' => 'समकालीन कथा यात्रा', 'name_en' => 'Contemporary Voices Series', 'slug' => 'contemporary-voices', 'description_ne' => 'नवपुस्ताका सशक्त कथाकार तथा उपन्यासकारहरूको शृङ्खला।', 'description_en' => 'Bold new fiction from emerging voices across Nepal’s provinces.'],
            ['name_ne' => 'नेपाल ज्ञान कोष', 'name_en' => 'Nepal Knowledge Series', 'slug' => 'nepal-knowledge', 'description_ne' => 'इतिहास, संस्कृति र दर्शनका अनुसन्धानमूलक पुस्तकहरू।', 'description_en' => 'Accessible works on Nepalese history, culture, and Eastern philosophy.'],
        ];

        foreach ($seriesList as $ser) {
            Series::updateOrCreate(['slug' => $ser['slug']], $ser);
        }

        $translators = [
            ['name_ne' => 'मन्जुला राई', 'name_en' => 'Manjula Rai', 'slug' => 'manjula-rai', 'bio_ne' => 'विश्व साहित्यका उत्कृष्ट कृतिहरूलाई सरल र मधुर नेपालीमा अनुवाद गर्ने चर्चित अनुवादक।', 'bio_en' => 'Acclaimed literary translator bringing world fiction into natural, lyrical Nepali.'],
            ['name_ne' => 'प्रभात घिमिरे', 'name_en' => 'Prabhat Ghimire', 'slug' => 'prabhat-ghimire', 'bio_ne' => 'नेपाली, मैथिली र अंग्रेजी भाषाबीच सेतु निर्माण गर्ने अनुवादक तथा समीक्षक।', 'bio_en' => 'Translator and critic working across Nepali, Maithili, and English literature.'],
            ['name_ne' => 'सुनिता श्रेष्ठ', 'name_en' => 'Sunita Shrestha', 'slug' => 'sunita-shrestha', 'bio_ne' => 'नेवारी तथा बौद्ध दर्शनसम्बन्धी ग्रन्थहरूको अनुवादक।', 'bio_en' => 'Specialist translator of Newari heritage texts and Buddhist philosophy.'],
            ['name_ne' => 'राजन न्यौपाने', 'name_en' => 'Rajan Neupane', 'slug' => 'rajan-neupane', 'bio_ne' => 'दक्षिण एसियाली निबन्ध र जीवनी अनुवादमा सक्रिय।', 'bio_en' => 'Translator focused on South Asian essays, memoirs, and non-fiction.'],
        ];

        foreach ($translators as $tr) {
            Translator::updateOrCreate(['slug' => $tr['slug']], $tr);
        }

        $authors = [
            ['name_ne' => 'डा. माधवप्रसाद देवकोटा', 'name_en' => 'Dr. Madhav Prasad Devkota', 'slug' => 'madhav-prasad-devkota', 'featured' => true],
            ['name_ne' => 'सरिता तुलाधर', 'name_en' => 'Sarita Tuladhar', 'slug' => 'sarita-tuladhar', 'featured' => true],
            ['name_ne' => 'नवीनचन्द्र पौडेल', 'name_en' => 'Navin Chandra Poudel', 'slug' => 'navin-chandra-poudel', 'featured' => true],
            ['name_ne' => 'मीरा भट्टराई', 'name_en' => 'Meera Bhattarai', 'slug' => 'meera-bhattarai', 'featured' => true],
            ['name_ne' => 'केशवराज पन्त', 'name_en' => 'Keshav Raj Pant', 'slug' => 'keshav-raj-pant', 'featured' => true],
            ['name_ne' => 'अनिता लिम्बू', 'name_en' => 'Anita Limbu', 'slug' => 'anita-limbu', 'featured' => true],
            ['name_ne' => 'रमेशविक्रम थापा', 'name_en' => 'Ramesh Bikram Thapa', 'slug' => 'ramesh-bikram-thapa', 'featured' => false],
            ['name_ne' => 'शकुन्तला झा', 'name_en' => 'Shakuntala Jha', 'slug' => 'shakuntala-jha', 'featured' => true],
            ['name_ne' => 'दीपेन्द्र अधिकारी', 'name_en' => 'Dipendra Adhikari', 'slug' => 'dipendra-adhikari', 'featured' => false],
            ['name_ne' => 'उर्मिला गुरुङ', 'name_en' => 'Urmila Gurung', 'slug' => 'urmila-gurung', 'featured' => true],
            ['name_ne' => 'प्रो. हरिश्चन्द्र शर्मा', 'name_en' => 'Prof. Harishchandra Sharma', 'slug' => 'harishchandra-sharma', 'featured' => false],
            ['name_ne' => 'सपना ताम्राकार', 'name_en' => 'Sapana Tamrakar', 'slug' => 'sapana-tamrakar', 'featured' => false],
            ['name_ne' => 'विवेक कोइराला', 'name_en' => 'Bibek Koirala', 'slug' => 'bibek-koirala', 'featured' => false],
            ['name_ne' => 'कमला बस्नेत', 'name_en' => 'Kamala Basnet', 'slug' => 'kamala-basnet', 'featured' => false],
            ['name_ne' => 'तेजनारायण चौधरी', 'name_en' => 'Tej Narayan Chaudhary', 'slug' => 'tej-narayan-chaudhary', 'featured' => false],
        ];

        foreach ($authors as $idx => $a) {
            $photo = AssetGenerator::makeAuthorAvatar($a['slug'], $a['name_en'], $idx);
            Author::updateOrCreate(['slug' => $a['slug']], [
                'name_ne' => $a['name_ne'],
                'name_en' => $a['name_en'],
                'bio_ne' => "{$a['name_ne']} समकालीन नेपाली साहित्य र चिन्तनका स्थापित हस्ताक्षर हुन्। पहाड, मधेस र सहरका मानवीय संवेदनालाई उनी आफ्ना कृतिहरूमा सूक्ष्मताका साथ उतार्छन्।",
                'bio_en' => "{$a['name_en']} is a celebrated voice in contemporary Nepalese letters, known for luminous prose rooted in Himalayan communities, memory, and social transformation.",
                'interview_ne' => "प्रश्न: तपाईंको लेखन यात्रा कसरी सुरु भयो?\nउत्तर: बाल्यकालमा हजुरबुबाको काखमा सुनेका लोककथा र पुस्तकालयका पुराना पत्रिकाहरूले मलाई शब्दसँग प्रेम गर्न सिकायो।",
                'interview_en' => "Q: How did your writing journey begin?\nA: Listening to folktales on winter evenings in the hills and discovering worn paperbacks in our local community library taught me the quiet power of stories.",
                'photo' => $photo,
                'email' => str_replace('-', '.', $a['slug']) . '@authors.pustaksansar.com.np',
                'social_links' => [
                    'facebook' => 'https://facebook.com/pustaksansar',
                    'instagram' => 'https://instagram.com/pustaksansar',
                ],
                'is_featured' => $a['featured'],
            ]);
        }
    }
}
